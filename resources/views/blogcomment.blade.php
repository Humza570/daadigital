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
            <span>At {{$comment->created_at->format('g: i a')}} On {{$comment->created_at->format('d M Y')}}</span>
        </h5>
        <div class="at-reply">{{$comment->comment}}</div>
        @auth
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
        @endauth
    </div>
    @include('.blogcomment', ['comments' => $comment->replies, 'depth' => $dep])
</div>
@endforeach
<script>
    $(document).ready(function() {
    // Handle click on Reply button
    $('.btn-reply.reply').on('click', function(e) {
        e.preventDefault(); // Prevent default link behavior
        
        var commentId = $(this).data('id'); // Get comment ID
        
        // Set the value of parent_id input
        $('#parent_id').val(commentId);
        
        // Show the Cancel button and hide the Reply button
        $(this).hide();
        $(this).siblings('.cancel').show();
    });
    
    // Handle click on Cancel button
    $('.btn-reply.cancel').on('click', function(e) {
        e.preventDefault(); // Prevent default link behavior
        
        // Clear the value of parent_id input
        $('#parent_id').val('');
        
        // Show the Reply button and hide the Cancel button
        $(this).hide();
        $(this).siblings('.reply').show();
    });
});
</script>