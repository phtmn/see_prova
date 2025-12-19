@if(session('success'))
<div class="alert alert-light  alert-dismissible fade show" role="alert" id="alert">
    <span>{{ session('success')}} </span>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

@if(session('error'))
<div class="alert alert-danger" role="alert">{{ session('error')}}</div>
@endif

@if(session('warning'))
<div class="alert alert-warning alert-dismissible">
    <span class="white-text">{{session('warning')}}
    </span>
</div>
@endif

@if ($errors->any())
<div class="alert alert-warning  alert-dismissible">        
    <p>
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </p>
</div>
@endif

<script>
    setTimeout(function() {
        let alert = document.getElementById('alert');
        if (alert) {
            alert.style.display = 'none';
        }
    }, 5000);
</script>