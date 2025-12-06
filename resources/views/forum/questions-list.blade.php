<div class="row">
    <div class="col-lg-8">
        <!-- Header Create Post (hanya untuk user yang login) -->
        @if(Auth::check())
        <div class="card mb-3">
            <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                    <div class="user-avatar me-3">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                    <button class="btn btn-outline-secondary w-100 text-start" 
                            onclick="window.location.href='/?view=ask'">
                        Apa yang ingin Anda tanyakan atau bagikan?
                    </button>
                </div>
            </div>
        </div>
        @endif

        <!-- Questions Feed -->
        @if(isset($questions) && $questions->count() > 0)
            @foreach($questions as $question)
            <div class="card question-card mb-3">
                <div class="card-body">
                    <!-- Question Meta -->
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div class="d-flex align-items-center">
                            <div class="user-avatar-sm me-2">
                                {{ strtoupper(substr($question->user->name ?? 'U', 0, 1)) }}
                            </div>
                            <div>
                                <small class="d-block">
                                    <a href="/?view=profile&user_id={{ $question->user_id }}" class="text-decoration-none">
                                        <strong>{{ $question->user->name ?? 'Anonymous' }}</strong>
                                    </a>
                                    @if($question->user->location ?? false)
                                        <span class="text-muted"> • dari {{ $question->user->location }}</span>
                                    @endif
                                </small>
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
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                </li>
                                <li>
                                    <form action="/question/{{ $question->id }}" method="POST" class="d-inline">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="dropdown-item">
                                            <i class="fas fa-trash"></i> Hapus
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                        @endif
                    </div>

                    <!-- Question Content -->
                    <h5 class="card-title">
                        <a href="/?view=question&id={{ $question->id }}" class="text-decoration-none text-dark">
                            {{ $question->title }}
                        </a>
                    </h5>
                    <p class="card-text">{{ Str::limit($question->content, 300) }}</p>

                    <!-- Question Stats & Actions -->
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="d-flex">
                            <a href="/?view=question&id={{ $question->id }}" class="btn btn-sm btn-outline-secondary me-2">
                                <i class="fas fa-comment"></i> {{ $question->answers->count() ?? 0 }} Jawaban
                            </a>
                        </div>
                        @if(!Auth::check())
                            <small class="text-muted">
                                <a href="#" data-bs-toggle="modal" data-bs-target="#loginModal">Login</a> untuk vote & jawab
                            </small>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach

            <!-- Pagination -->
            <div class="mt-4">
                {{ $questions->links() }}
            </div>
        @else
            <!-- Empty State -->
            <div class="card">
                <div class="card-body text-center py-5">
                    <i class="fas fa-question-circle fa-3x text-muted mb-3"></i>
                    <h4>Belum ada pertanyaan</h4>
                    <p class="text-muted">Jadilah yang pertama mengajukan pertanyaan!</p>
                    @if(Auth::check())
                        <a href="/?view=ask" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Ajukan Pertanyaan
                        </a>
                    @else
                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#registerModal">
                            <i class="fas fa-user-plus"></i> Daftar untuk Bertanya
                        </button>
                    @endif
                </div>
            </div>
        @endif
    </div>

    <!-- Sidebar -->
    <div class="col-lg-4">
        <!-- Info untuk Guest -->
        @if(!Auth::check())
        <div class="card mb-3">
            <div class="card-header bg-primary text-white">
                <h6 class="mb-0"><i class="fas fa-info-circle"></i> Mengapa Bergabung?</h6>
            </div>
            <div class="card-body">
                <ul class="list-unstyled">
                    <li class="mb-2"><i class="fas fa-check text-success"></i> Ajukan pertanyaan</li>
                    <li class="mb-2"><i class="fas fa-check text-success"></i> Berikan jawaban</li>
                    <li class="mb-2"><i class="fas fa-check text-success"></i> Upvote/downvote</li>
                    <li class="mb-2"><i class="fas fa-check text-success"></i> Ikuti user lain</li>
                    <li><i class="fas fa-check text-success"></i> Buat profil pribadi</li>
                </ul>
                <button class="btn btn-primary w-100" data-bs-toggle="modal" data-bs-target="#registerModal">
                    Daftar Gratis
                </button>
            </div>
        </div>
        @endif

        <!-- Popular Topics -->
        <div class="card mb-3">
            <div class="card-header bg-light">
                <h6 class="mb-0"><i class="fas fa-fire"></i> Topik Populer</h6>
            </div>
            <div class="card-body">
                <div class="list-group list-group-flush">
                    <a href="#" class="list-group-item list-group-item-action">
                        <i class="fas fa-globe"></i> Internet
                    </a>
                    <a href="#" class="list-group-item list-group-item-action">
                        <i class="fas fa-laptop-code"></i> Teknologi
                    </a>
                    <a href="#" class="list-group-item list-group-item-action">
                        <i class="fas fa-graduation-cap"></i> Pendidikan
                    </a>
                    <a href="#" class="list-group-item list-group-item-action">
                        <i class="fas fa-briefcase"></i> Bisnis
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.user-avatar {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    font-size: 18px;
}

.user-avatar-sm {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    font-size: 14px;
}

.question-card {
    border: 1px solid #e0e0e0;
    border-radius: 8px;
    transition: box-shadow 0.2s;
}

.question-card:hover {
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}
</style>