<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Question;
use App\Models\Answer;
use App\Models\Comment;
use App\Models\Follower;
use App\Models\QuestionTag;
use App\Models\Vote;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class ForumController extends Controller
{
    public function index(Request $request)
    {
        $view = $request->get('view', 'questions');
        $data = ['view' => $view];
        
        switch ($view) {
            case 'ask':
                // Hanya user login yang bisa akses halaman tanya
                if (!Auth::check()) {
                    return redirect('/')->with('error', 'Silakan login untuk bertanya');
                }
                break;
                
            case 'profile':
                $profileId = $request->get('user_id');
                if (!$profileId) {
                    return redirect('/')->with('error', 'User tidak ditemukan');
                }
                
                $profileUser = User::find($profileId);
                if (!$profileUser) {
                    return redirect('/')->with('error', 'User tidak ditemukan');
                }
                
                $data['profileUser'] = $profileUser;
                $data['questions'] = Question::where('user_id', $profileId)->get();
                $data['answers'] = Answer::where('user_id', $profileId)->get();
                
                // Hanya user login yang bisa follow
                if (Auth::check()) {
                    $data['isFollowing'] = Auth::user()->isFollowing($profileId);
                    $data['followersCount'] = $profileUser->followers()->count();
                    $data['followingCount'] = $profileUser->following()->count();
                } else {
                    $data['isFollowing'] = false;
                    $data['followersCount'] = $profileUser->followers()->count();
                    $data['followingCount'] = $profileUser->following()->count();
                }
                break;
                
            case 'question':
                $questionId = $request->get('id');
                if ($questionId) {
                    $data['question'] = Question::with(['user', 'answers.user'])->find($questionId);
                } else {
                    return redirect('/')->with('error', 'Pertanyaan tidak ditemukan');
                }
                break;
                
            default: // 'questions'
                $data['questions'] = Question::with('user')
                    ->orderBy('created_at', 'desc')
                    ->paginate(10);
                break;
        }
        
        return view('forum.index', $data);
    }

    private function questionsView()
{
    $questions = Question::with('user', 'answers')
        ->orderBy('created_at', 'desc')
        ->paginate(10);
    
    // Jika tidak ada pertanyaan, buat data dummy untuk demo
    if ($questions->isEmpty()) {
        // Coba buat beberapa pertanyaan dummy
        try {
            $user = Auth::user();
            
            $sampleQuestions = [
                [
                    'title' => 'Apa yang Anda lakukan jika di kantor ketahuan buka forum?',
                    'content' => 'Manager sampai staff di Divisi kami 95% Semua User Forum Kita malah suka sharing atau diskusi kalo ada tulisan di forum yang menarik. Beruntung aku ada dilingkungan positif dan tidak ada tekanan kerjaan yang membuat sampai aku berhenti.'
                ],
                [
                    'title' => 'Bagaimana cara belajar programming yang efektif untuk pemula?',
                    'content' => 'Saya baru mulai belajar programming, mohon tips dan saran dari yang sudah berpengalaman. Apakah harus mulai dari dasar atau langsung ke framework?'
                ],
                [
                    'title' => 'Framework PHP terbaik untuk tahun 2024?',
                    'content' => 'Dengan banyaknya pilihan framework PHP seperti Laravel, Symfony, CodeIgniter, mana yang paling recommended untuk project baru?'
                ],
                [
                    'title' => 'Cara meningkatkan keamanan website dari serangan hacker?',
                    'content' => 'Website saya baru saja terkena serangan SQL injection. Apa saja langkah-langkah yang harus saya ambil untuk meningkatkan keamanan?'
                ],
                [
                    'title' => 'Apakah remote work akan menjadi masa depan pekerjaan IT?',
                    'content' => 'Setelah pandemi, banyak perusahaan yang menerapkan work from home. Apakah ini akan menjadi trend permanen di industri IT?'
                ]
            ];
            
            foreach ($sampleQuestions as $index => $sample) {
                Question::create([
                    'title' => $sample['title'],
                    'content' => $sample['content'],
                    'user_id' => $user->id,
                    'created_at' => now()->subDays($index * 2) // Buat tanggal berbeda
                ]);
            }
            
            // Refresh questions setelah membuat dummy
            $questions = Question::with('user', 'answers')
                ->orderBy('created_at', 'desc')
                ->paginate(10);
                
        } catch (\Exception $e) {
            // Jika error, lanjutkan dengan collection kosong
        }
    }
    
    return view('forum.index', [
        'questions' => $questions,
        'view' => 'questions'
    ]);
}

    private function askView()
    {
        // Inisialisasi $users dengan koleksi kosong
        $users = collect([]);
        
        // Coba ambil data users, tapi handle jika error
        try {
            $users = User::where('id', '!=', Auth::id())->get();
        } catch (\Exception $e) {
            // Jika error, tetap lanjut dengan collection kosong
            $users = collect([]);
        }
        
        return view('forum.index', [
            'view' => 'ask',
            'users' => $users
        ]);
    }

    private function profileView($userId)
    {
        $user = User::find($userId);
        
        if (!$user) {
            return redirect('/')->with('error', 'User not found');
        }
        
        $questions = Question::where('user_id', $userId)->get();
        $answers = Answer::where('user_id', $userId)->get();
        
        // Handle jika user belum memiliki data
        $isFollowing = false;
        $followersCount = 0;
        $followingCount = 0;
        
        try {
            $isFollowing = Auth::user()->isFollowing($userId);
            $followersCount = $user->followers()->count();
            $followingCount = $user->following()->count();
        } catch (\Exception $e) {
            // Jika error, gunakan default values
        }
        
        return view('forum.index', [
            'view' => 'profile',
            'profileUser' => $user,
            'questions' => $questions,
            'answers' => $answers,
            'isFollowing' => $isFollowing,
            'followersCount' => $followersCount,
            'followingCount' => $followingCount
        ]);
    }

    private function questionView($questionId)
    {
        $question = Question::with('user', 'answers.user', 'answers.comments.user', 'tags.user')
            ->find($questionId);
        
        if (!$question) {
            return redirect('/')->with('error', 'Question not found');
        }
        
        return view('forum.index', [
            'view' => 'question',
            'question' => $question
        ]);
    }

    // Authentication Methods
    // Authentication Methods
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|string',
            'password' => 'required'
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $credentials = $request->only('password');
        
        // Coba login dengan email
        $credentials['email'] = $request->email;
        
        if (Auth::attempt($credentials)) {
            return redirect('/');
        }
        
        // Jika gagal dengan email, coba dengan username
        $credentials = [
            'username' => $request->email,
            'password' => $request->password
        ];
        
        if (Auth::attempt($credentials)) {
            return redirect('/');
        }

        return back()->withErrors(['email' => 'Email/Username atau password salah'])->withInput();
    }

    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'username' => 'required|string|max:255|unique:users',
            'location' => 'required|string',
            'password' => 'required|string|min:8|confirmed',
        ]);
    
        if ($validator->fails()) {
            // Kembali ke halaman login dengan error dan data input
            return redirect('/')
                ->withErrors($validator)
                ->withInput()
                ->with('showRegisterModal', true);
        }
    
        // Buat user baru
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'username' => $request->username,
            'location' => $request->location,
            'password' => Hash::make($request->password),
        ]);
    
        // Redirect ke halaman login dengan pesan sukses dan data email
        return redirect('/')
            ->with('success', 'Registration successful! Please login with your new account.')
            ->with('registered_email', $request->email);
    }

    public function logout()
    {
        Auth::logout();
        return redirect('/');
    }

    // Question Methods
    public function postQuestion(Request $request)
    {
        if (!Auth::check()) {
            return redirect('/')->with('error', 'Silakan login untuk bertanya');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        $question = Question::create([
            'title' => $request->title,
            'content' => $request->content,
            'user_id' => Auth::id()
        ]);

        return redirect('/?view=question&id=' . $question->id);
    }
    public function deleteQuestion($id)
    {
        if (!Auth::check()) {
            abort(403, 'Silakan login terlebih dahulu');
        }

        $question = Question::findOrFail($id);
        
        if ($question->user_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki akses');
        }

        $question->delete();
        return redirect('/')->with('success', 'Pertanyaan berhasil dihapus');
    }

    public function updateQuestion(Request $request, $id)
    {
        if (!Auth::check()) {
            abort(403, 'Silakan login terlebih dahulu');
        }

        $question = Question::findOrFail($id);
        
        if ($question->user_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki akses');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string'
        ]);

        $question->update([
            'title' => $request->title,
            'content' => $request->content
        ]);
        return redirect('/?view=question&id=' . $question->id)->with('success', 'Pertanyaan berhasil diperbarui');
    }
    // Answer Methods
    public function postAnswer(Request $request)
    {
        if (!Auth::check()) {
            return redirect('/')->with('error', 'Silakan login untuk menjawab');
        }

        $request->validate([
            'content' => 'required|string',
            'question_id' => 'required|exists:questions,id'
        ]);

        Answer::create([
            'content' => $request->content,
            'question_id' => $request->question_id,
            'user_id' => Auth::id()
        ]);

        return redirect('/?view=question&id=' . $request->question_id);
    }
    public function updateAnswer(Request $request, $id)
    {
        if (!Auth::check()) {
            abort(403, 'Silakan login terlebih dahulu');
        }

        $answer = Answer::findOrFail($id);
        
        if ($answer->user_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki akses');
        }

        $request->validate([
            'content' => 'required|string'
        ]);

        $answer->update([
            'content' => $request->content
        ]);

        return redirect('/?view=question&id=' . $answer->question_id)->with('success', 'Jawaban berhasil diperbarui');
    }

    public function deleteAnswer($id)
    {
        if (!Auth::check()) {
            abort(403, 'Silakan login terlebih dahulu');
        }

        $answer = Answer::findOrFail($id);
        
        if ($answer->user_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki akses');
        }

        $questionId = $answer->question_id;
        $answer->delete();

        return redirect('/?view=question&id=' . $questionId)->with('success', 'Jawaban berhasil dihapus');
    }


    // Comment Methods
    public function postComment(Request $request)
    {
        if (!Auth::check()) {
            return redirect('/')->with('error', 'Silakan login untuk berkomentar');
        }

        $request->validate([
            'content' => 'required|string',
            'answer_id' => 'required|exists:answers,id'
        ]);

        Comment::create([
            'content' => $request->content,
            'answer_id' => $request->answer_id,
            'user_id' => Auth::id()
        ]);

        $answer = Answer::find($request->answer_id);
        return redirect('/?view=question&id=' . $answer->question_id)->with('success', 'Komentar berhasil ditambahkan');
    }

    // Follow Methods
    public function follow($userId)
    {
        if (!Auth::check()) {
            return redirect('/')->with('error', 'Silakan login untuk mengikuti user');
        }

        $user = User::findOrFail($userId);
        
        if (Auth::id() == $userId) {
            return back()->with('error', 'Tidak bisa mengikuti diri sendiri');
        }

        if (!Auth::user()->isFollowing($userId)) {
            Follower::create([
                'follower_id' => Auth::id(),
                'following_id' => $userId
            ]);
        }

        return redirect('/?view=profile&user_id=' . $userId)->with('success', 'Berhasil mengikuti user');
    }

    public function unfollow($userId)
    {
        if (!Auth::check()) {
            return redirect('/')->with('error', 'Silakan login untuk berhenti mengikuti');
        }

        Follower::where('follower_id', Auth::id())
            ->where('following_id', $userId)
            ->delete();

        return redirect('/?view=profile&user_id=' . $userId)->with('success', 'Berhasil berhenti mengikuti');
    }

    // Vote Methods
    public function upvote($answerId)
    {
        if (!Auth::check()) {
            return redirect('/')->with('error', 'Silakan login untuk melakukan vote');
        }

        $answer = Answer::findOrFail($answerId);
        
        $existingVote = Vote::where('user_id', Auth::id())
            ->where('answer_id', $answerId)
            ->first();

        if ($existingVote) {
            if ($existingVote->type == 1) {
                $existingVote->delete();
                $answer->decrement('votes');
            } else {
                $existingVote->update(['type' => 1]);
                $answer->increment('votes', 2);
            }
        } else {
            Vote::create([
                'user_id' => Auth::id(),
                'answer_id' => $answerId,
                'type' => 1
            ]);
            $answer->increment('votes');
        }

        return back();
    }


    public function downvote($answerId)
    {
        if (!Auth::check()) {
            return redirect('/')->with('error', 'Silakan login untuk melakukan vote');
        }

        $answer = Answer::findOrFail($answerId);
        
        $existingVote = Vote::where('user_id', Auth::id())
            ->where('answer_id', $answerId)
            ->first();

        if ($existingVote) {
            if ($existingVote->type == -1) {
                $existingVote->delete();
                $answer->increment('votes');
            } else {
                $existingVote->update(['type' => -1]);
                $answer->decrement('votes', 2);
            }
        } else {
            Vote::create([
                'user_id' => Auth::id(),
                'answer_id' => $answerId,
                'type' => -1
            ]);
            $answer->decrement('votes');
        }

        return back();
    }
}