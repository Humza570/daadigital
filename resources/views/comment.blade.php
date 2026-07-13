@foreach($comments as $comment)
@php $dep = $depth-1; @endphp
<div class="co-item" @if($comment->parent_id != null) style="margin-left:40px;" @endif>
    <div class="avatar-pic">
        @if($comment->user_info['avatar'])
        <img src="{{asset('Profile/'.$comment->user_info['avatar'])}}" alt="Daadigital">
        @else
        <img src="img/product-single/avatar-1.png" alt="Daadigital">
        @endif
    </div>
    <div class="avatar-text">
        <h5>{{$comment->user_info['name']}} 
            @if($products->uid == $comment->user_id) 
            <span>Author</span> 
            @else 
            <span>Purchased</span> 
            @endif
            <span>At {{$comment->created_at->format('g: i a')}} On {{$comment->created_at->format('d M Y')}}</span>
        </h5>
        <div class="at-reply">{{$comment->comment}}</div>
        @auth
        @if(Auth::user()->type=='admin' || $products->uid == Auth::user()->id || $comment->user_id == Auth::user()->id || $comment->isAuthUserParent())
        @if($dep)
        <div class="button">
            <a href="#" class="btn btn-reply reply" data-id="{{$comment->id}}">
                <i class="fa fa-reply" aria-hidden="true"></i>Reply
            </a>
            <a href="" class="btn btn-reply cancel" style="display: none;">
                <i class="fa fa-trash" aria-hidden="true"></i>Cancel
            </a>
        </div>
        @endif
        @endif
        @endauth
    </div>
    @include('.comment', ['comments' => $comment->replies, 'depth' => $dep])
</div>
@endforeach
