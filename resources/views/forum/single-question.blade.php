@if(isset($question) && $question)
<div class="row">
    <div class="col-lg-8">
        <!-- Question -->
        <div class="card mb-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div class="d-flex align-items-center">
                        <div class="user-avatar me-3">
                            {{ strtoupper(substr($question->user->name ?? 'U', 0, 1)) }}
                        </div>
                        <div>
                            <h6 class="mb-0">
                                <a href="/?view=profile&user_id={{ $question->user_id }}" class="text-decoration-none">
                                    {{ $question->user->name ?? 'Anonymous' }}
                                </a>
                            </h6>
                            <small class="text-muted">{{ $question->created_at->diffForHumans() }}</small>
                        </div>
                    </div>
                    @if(Auth::check() && Auth::id() == $question->user_id)
                    <div class="dropdown">
                        <button class="btn btn-sm" type="button" data-bs-toggle="dropdown">
                            <i class="fas fa-ellipsis-h"></i>
                        </button>
                        <ul class="dropdown-menu">
                            <li>
                                <a class="dropdown-item" href="#" onclick="editQuestion({{ $question->id }})">
                                    <i class="fas fa-edit"></i> Edit Pertanyaan
                                </a>
                            </li>
                            <li>
                                <form action="/question/{{ $question->id }}" method="POST" class="d-inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="dropdown-item">
                                        <i class="fas fa-trash"></i> Hapus Pertanyaan
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                    @endif
                </div>
                
                <h2 class="mb-3">{{ $question->title }}</h2>
                <div class="mb-4">
                    <p style="font-size: 1.1rem; line-height: 1.6;">{{ $question->content }}</p>
                </div>
                
                <div class="d-flex align-items-center mb-3">
                    <span class="me-3">
                        <i class="fas fa-comment"></i> {{ $question->answers->count() ?? 0 }} Jawaban
                    </span>
                    @if(!Auth::check())
                        <small class="text-muted">
                            <a href="#" data-bs-toggle="modal" data-bs-target="#loginModal">Login</a> untuk vote & jawab
                        </small>
                    @endif
                </div>
            </div>
        </div>
        
        <!-- Answers Count -->
        <h4 class="mb-3">{{ $question->answers->count() ?? 0 }} Jawaban</h4>
        
        <!-- Answers -->
        @if($question->answers && $question->answers->count() > 0)
            @foreach($question->answers as $answer)
            <div class="card mb-3">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="d-flex align-items-center">
                            <div class="user-avatar-sm me-3">
                                {{ strtoupper(substr($answer->user->name ?? 'U', 0, 1)) }}
                            </div>
                            <div>
                                <h6 class="mb-0">
                                    <a href="/?view=profile&user_id={{ $answer->user_id }}" class="text-decoration-none">
                                        {{ $answer->user->name ?? 'Anonymous' }}
                                    </a>
                                </h6>
                                <small class="text-muted">{{ $answer->created_at->diffForHumans() }}</small>
                            </div>
                        </div>
                        @if(Auth::check() && Auth::id() == $answer->user_id)
                        <div class="dropdown">
                            <button class="btn btn-sm" type="button" data-bs-toggle="dropdown">
                                <i class="fas fa-ellipsis-h"></i>
                            </button>
                            <ul class="dropdown-menu">
                                <li>
                                    <a class="dropdown-item" href="#" onclick="editAnswer({{ $answer->id }})">
                                        <i class="fas fa-edit"></i> Edit Jawaban
                                    </a>
                                </li>
                                <li>
                                    <form action="/answer/{{ $answer->id }}" method="POST" class="d-inline">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="dropdown-item">
                                            <i class="fas fa-trash"></i> Hapus Jawaban
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                        @endif
                    </div>
                    
                    <p class="mb-3">{{ $answer->content }}</p>
                    
                    @if(Auth::check())
                    <div class="d-flex align-items-center">
                        <button class="btn btn-sm btn-outline-primary me-2" onclick="vote({{ $answer->id }}, 'up')">
                            <i class="fas fa-thumbs-up"></i> Upvote
                            <span class="ms-1">{{ $answer->votes ?? 0 }}</span>
                        </button>
                        <button class="btn btn-sm btn-outline-secondary me-2" onclick="vote({{ $answer->id }}, 'down')">
                            <i class="fas fa-thumbs-down"></i> Downvote
                        </button>
                    </div>
                    @else
                        <small class="text-muted">
                            <a href="#" data-bs-toggle="modal" data-bs-target="#loginModal">Login</a> untuk vote
                        </small>
                    @endif
                </div>
            </div>
            @endforeach
        @else
            <div class="card">
                <div class="card-body text-center py-4">
                    <i class="fas fa-comments fa-2x text-muted mb-3"></i>
                    <h5>Belum ada jawaban</h5>
                    <p class="text-muted">Jadilah yang pertama menjawab pertanyaan ini!</p>
                    @if(Auth::check())
                        <a href="#answerForm" class="btn btn-primary">Jawab Sekarang</a>
                    @else
                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#loginModal">
                            Login untuk Menjawab
                        </button>
                    @endif
                </div>
            </div>
        @endif
        
        <!-- Your Answer (only for logged in users) -->
        @if(Auth::check())
        <div class="card mt-4" id="answerForm">
            <div class="card-body">
                <h5 class="card-title mb-3">Jawaban Anda</h5>
                <form action="/answer" method="POST">
                    @csrf
                    <input type="hidden" name="question_id" value="{{ $question->id }}">
                    <div class="mb-3">
                        <textarea class="form-control" name="content" rows="5" 
                                  placeholder="Tulis jawaban Anda di sini..." required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-paper-plane"></i> Kirim Jawaban
                    </button>
                </form>
            </div>
        </div>
        @else
        <div class="card mt-4">
            <div class="card-body text-center">
                <h5>Ingin menjawab pertanyaan ini?</h5>
                <p class="text-muted mb-3">Login atau daftar untuk berpartisipasi dalam diskusi</p>
                <div class="d-flex justify-content-center gap-2">
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#loginModal">
                        Login
                    </button>
                    <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#registerModal">
                        Daftar Gratis
                    </button>
                </div>
            </div>
        </div>
        @endif
    </div>
    
    <!-- Sidebar -->
    <div class="col-lg-4">
        <!-- Related Questions -->
        <div class="card mb-3">
            <div class="card-header bg-light">
                <h6 class="mb-0"><i class="fas fa-link"></i> Pertanyaan Terkait</h6>
            </div>
            <div class="card-body">
                @php
                    $relatedQuestions = \App\Models\Question::where('id', '!=', $question->id)
                        ->inRandomOrder()
                        ->limit(3)
                        ->get();
                @endphp
                @foreach($relatedQuestions as $related)
                <div class="mb-2">
                    <a href="/?view=question&id={{ $related->id }}" class="text-decoration-none">
                        {{ Str::limit($related->title, 50) }}
                    </a>
                </div>
                @endforeach
            </div>
        </div>
        
        <!-- Question Stats -->
        <div class="card">
            <div class="card-header bg-light">
                <h6 class="mb-0"><i class="fas fa-chart-bar"></i> Statistik</h6>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-6 mb-3">
                        <div class="display-6">{{ $question->answers->count() ?? 0 }}</div>
                        <small class="text-muted">Jawaban</small>
                    </div>
                    <div class="col-6 mb-3">
                        <div class="display-6">{{ $question->created_at->format('d M Y') }}</div>
                        <small class="text-muted">Dibuat</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@else
    <div class="alert alert-danger">Pertanyaan tidak ditemukan.</div>
@endif