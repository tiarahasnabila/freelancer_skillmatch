<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Job;
use App\Models\Chat;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class JobController extends Controller
{
    use AuthorizesRequests;

    //halaman freelancer:list job milik freelancer
    public function index()
    {
        $jobs = Job::with('category')
            ->where('freelancer_id', Auth::id())
            ->latest()
            ->get();
        return view('jobs.index', compact('jobs'));
    }

    //halaman client menampilkan semua job yg aktif
    public function clientIndex()
    {
    $jobs = Job::with(['freelancer.profile', 'category'])
        ->where('is_active', true)
        ->latest()
        ->get();

    return view('client.jobs.index', compact('jobs'));
    }

    //tambah job
    public function create()
    {
        $categories = Category::all();
        return view('jobs.create', compact('categories'));
    }

    //menyimpan job baru
    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'description' => 'required|string',
            'starting_price' => 'required|numeric|min:0',
            'is_active' => 'required|boolean',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'video_link' => 'nullable|url',
        ]);

        $data['freelancer_id'] = Auth::id();

        // Handle Image Upload
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('services', 'public');
            $data['image'] = $imagePath;
        }

        Job::create($data);

        return redirect()->route('freelancer.services')->with('success', 'Job Berhasil Ditambahkan.');
    }

    // melihat detail job (untuk freelancer sendiri)
    public function show(Job $job)
    {
        // $this->authorize('view', $job); // Commented out authorization for now until policy is confirmed
        return view('jobs.show', compact('job'));
    }

    public function edit(Job $job)
    {
        $categories = Category::all();
        return view('jobs.edit', compact('job', 'categories'));
    }

    public function update(Request $request, Job $job)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'description' => 'required|string',
            'starting_price' => 'required|numeric|min:0',
            'is_active' => 'required|boolean',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'video_link' => 'nullable|url',
        ]);

        // Handle Image Upload
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($job->image && \Illuminate\Support\Facades\Storage::disk('public')->exists($job->image)) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($job->image);
            }
            
            $imagePath = $request->file('image')->store('services', 'public');
            $data['image'] = $imagePath;
        }

        $job->update($data);

        return redirect()->route('freelancer.services')->with('success', 'Job updated successfully.');
    }

    public function destroy(Job $job)
    {
        // Safety Check: Block if Orders exist due to financial implications
        $hasOrders = \App\Models\Order::whereHas('offer', function ($query) use ($job) {
            $query->where('job_id', $job->id);
        })->exists();

        if ($hasOrders) {
            return redirect()->route('freelancer.services')
                ->with('error', 'Tidak dapat menghapus jasa ini karena memiliki riwayat pesanan (order) yang aktif atau selesai. Silakan arsipkan jasa ini dengan mengubah status menjadi tidak aktif.');
        }

        try {
            \Illuminate\Support\Facades\DB::transaction(function () use ($job) {
                // 1. Delete Image File if exists
                if ($job->image && \Illuminate\Support\Facades\Storage::disk('public')->exists($job->image)) {
                    \Illuminate\Support\Facades\Storage::disk('public')->delete($job->image);
                }

                // 2. Identify all related legacy data
                $offerIds = \App\Models\Offer::where('job_id', $job->id)->pluck('id');
                
                // 3. Delete ALL Chats related to this Job OR its Offers
                $chats = \App\Models\Chat::where('job_id', $job->id)
                            ->orWhereIn('offer_id', $offerIds)
                            ->get();
                            
                foreach ($chats as $chat) {
                    \App\Models\Message::where('chat_id', $chat->id)->delete();
                    $chat->delete();
                }

                // 4. Delete Milestones related to Offers
                if ($offerIds->isNotEmpty()) {
                    \App\Models\Milestone::whereIn('offer_id', $offerIds)->delete();
                }

                // 5. Delete Offers
                \App\Models\Offer::whereIn('id', $offerIds)->delete();

                // 6. Finally, delete the Job
                $job->delete();
            });

            return redirect()->route('freelancer.services')->with('success', 'Jasa berhasil dihapus. Semua chat dan penawaran terkait telah dibersihkan.');

        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Job Deletion Fatal Error: ' . $e->getMessage());
            return redirect()->route('freelancer.services')->with('error', 'Gagal menghapus jasa. Sistem mendeteksi kendala data: ' . $e->getMessage());
        }
    }

    //BARU
    public function dashboardIndex()
{
    $jobs = Job::with(['freelancer.profile', 'category'])
        ->where('is_active', true)
        ->latest()
        ->get();

     return view('dashboard.client.index', compact('jobs'));
}

// method baru
public function startChat($jobId)
{
    $job = Job::with('freelancer')->findOrFail($jobId);

    $freelancer = $job->freelancer;
    if (!$freelancer) {
        abort(404, 'Freelancer untuk job ini tidak ditemukan.');
    }

    // buat / ambil chat
    $chat = Chat::firstOrCreate([
        'job_id'        => $job->id,
        'client_id'     => Auth::id(),
        'freelancer_id' => $freelancer->id,
    ]);

    // redirect ke halaman chat dengan chat_id
    return redirect()->route('chat.show', $chat->id);
    // return redirect()->route('chat.show', ['chat_id' => $chat->id]);
}


// public function show($freelancerId)
// {
//     $freelancer = User::findOrFail($freelancerId);

//     $chat = Chat::firstOrCreate([
//         'client_id'     => Auth::id(),
//         'freelancer_id' => $freelancer->id,
//     ]);

//     return view('chat.index', compact('chat', 'freelancer'));
// }



}
