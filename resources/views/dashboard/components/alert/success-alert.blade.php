@if(\Session::has('success'))
    <div class="alert alert-success alert-dismissible p-t-20" role="alert">
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">×</span>
        </button>
        {{ \Session::get('success')}}
    </div>
@endif