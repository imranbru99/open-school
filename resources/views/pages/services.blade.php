@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Openschoolcrest offers Open Enrollment Skills Diagnostic, Subject Coaching Sessions, Study Guide Review Block, Guided Study Studio, Learner Cohort Circle, and Academic Mentor Progress Review across New Delhi, Noida, Gurugram, Faridabad and Delhi NCR.</p>
        <div class="grid-3">
            @foreach([
                ['open-enrollment-skills-diagnostic','Open Enrollment Skills Diagnostic','https://images.unsplash.com/photo-1503676260728-1c00da237a0e?auto=format&fit=crop&w=1600&q=80'],
                ['subject-coaching-sessions','Subject Coaching Sessions','https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1600&q=80'],
                ['study-guide-review-block','Study Guide Review Block','https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=1600&q=80'],
                ['guided-study-studio','Guided Study Studio','https://images.unsplash.com/photo-1497633762265-9d179a990aa6?auto=format&fit=crop&w=1600&q=80'],
                ['learner-cohort-circle','Learner Cohort Circle','https://images.unsplash.com/photo-1427507910887-958221ffee01?auto=format&fit=crop&w=1600&q=80'],
                ['academic-mentor-progress-review','Academic Mentor Progress Review','https://images.unsplash.com/photo-1517245380407-10de1393bdab?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad"><h3>{{ $title }}</h3></div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
