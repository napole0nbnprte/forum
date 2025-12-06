@if(isset($profileUser))
<div class="row">
    <div class="col-md-4">
        <div class="card">
            <div class="card-body text-center">
                <h4>{{ $profileUser->name }}</h4>
                <p class="text-muted">@{{ $profileUser->username }}</p>
                <p><strong>Location:</strong> {{ $profileUser->location }}</p>
                <p><strong>Email:</strong> {{ $profileUser->email }}</p>
                <p><strong>Bio:</strong> {{ $profileUser->bio ?? 'No bio yet' }}</p>
                
                <div class="row mb-3">
                    <div class="col-6">
                        <div class="card">
                            <div class="card-body py-2">
                                <h6 class="mb-0">{{ $followersCount ?? 0 }}</h6>
                                <small>Followers</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="card">
                            <div class="card-body py-2">
                                <h6 class="mb-0">{{ $followingCount ?? 0 }}</h6>
                                <small>Following</small>
                            </div>
                        </div>
                    </div>
                </div>
                
                @if(Auth::id() != $profileUser->id)
                    @if($isFollowing ?? false)
                        <form action="/unfollow/{{ $profileUser->id }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-danger btn-sm">Unfollow</button>
                        </form>
                    @else
                        <form action="/follow/{{ $profileUser->id }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-primary btn-sm">Follow</button>
                        </form>
                    @endif
                @endif
            </div>
        </div>
    </div>
    
    <div class="col-md-8">
        <ul class="nav nav-tabs">
            <li class="nav-item">
                <a class="nav-link active" data-bs-toggle="tab" href="#questions">Questions ({{ $questions->count() ?? 0 }})</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-bs-toggle="tab" href="#answers">Answers ({{ $answers->count() ?? 0 }})</a>
            </li>
        </ul>
        
        <div class="tab-content mt-3">
            <div class="tab-pane fade show active" id="questions">
                @if(isset($questions) && $questions->count() > 0)
                    @foreach($questions as $question)
                    <div class="card mb-2">
                        <div class="card-body">
                            <h6><a href="/?view=question&id={{ $question->id }}">{{ $question->title }}</a></h6>
                            <small class="text-muted">{{ $question->created_at->diffForHumans() }}</small>
                        </div>
                    </div>
                    @endforeach
                @else
                    <div class="alert alert-info mt-3">No questions yet.</div>
                @endif
            </div>
            
            <div class="tab-pane fade" id="answers">
                @if(isset($answers) && $answers->count() > 0)
                    @foreach($answers as $answer)
                    <div class="card mb-2">
                        <div class="card-body">
                            <p>{{ Str::limit($answer->content, 100) }}</p>
                            <small class="text-muted">
                                On: <a href="/?view=question&id={{ $answer->question_id }}">{{ $answer->question->title ?? 'Unknown' }}</a>
                                | {{ $answer->created_at->diffForHumans() }}
                                | Votes: {{ $answer->votes }}
                            </small>
                        </div>
                    </div>
                    @endforeach
                @else
                    <div class="alert alert-info mt-3">No answers yet.</div>
                @endif
            </div>
        </div>
    </div>
</div>
@else
    <div class="alert alert-danger">User not found.</div>
@endif