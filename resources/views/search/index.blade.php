@extends('_layouts.app')

@section('content')
    <livewire:search-component />
@endsection

<script src="{{ asset('assets/vendor/swiper/swiper-bundle.min.js') }}"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        new Swiper(".swiper", {
            slidesPerView: "auto",
            spaceBetween: 24,
            loop: true,
            navigation: {
                prevEl: "#prev-feature",
                nextEl: "#next-feature",
            },
        });
    });
</script>
