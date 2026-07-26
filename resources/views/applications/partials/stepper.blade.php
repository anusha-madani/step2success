@php
    // $currentStep: 1 = Apply, 2 = Review, 3 = Approval, 4 = Enrollment
    $steps = [
        1 => ['label' => 'Apply', 'icon' => 'fa-file-signature'],
        2 => ['label' => 'Review', 'icon' => 'fa-magnifying-glass'],
        3 => ['label' => 'Approval', 'icon' => 'fa-check-double'],
        4 => ['label' => 'Enrollment', 'icon' => 'fa-graduation-cap'],
    ];
    $current = $currentStep ?? 1;
@endphp

<div class="s2s-stepper">
    @foreach($steps as $num => $step)
        <div class="s2s-step {{ $num < $current ? 'is-done' : '' }} {{ $num === $current ? 'is-active' : '' }}">
            <div class="s2s-step-circle">
                @if($num < $current)
                    <i class="fa-solid fa-check"></i>
                @else
                    <i class="fa-solid {{ $step['icon'] }}"></i>
                @endif
            </div>
            <div class="s2s-step-label">{{ $step['label'] }}</div>
        </div>
        @if(!$loop->last)
            <div class="s2s-step-line {{ $num < $current ? 'is-done' : '' }}"></div>
        @endif
    @endforeach
</div>

<style>
    .s2s-stepper {
        display: flex; align-items: center; justify-content: center;
        max-width: 640px; margin: 0 auto 36px auto; padding: 0 12px;
    }
    .s2s-step { display: flex; flex-direction: column; align-items: center; gap: 8px; flex-shrink: 0; }
    .s2s-step-circle {
        width: 42px; height: 42px; border-radius: 50%;
        background: #f1f5f9; color: #94a3b8;
        display: flex; align-items: center; justify-content: center; font-size: 15px;
        border: 2px solid #e2e8f0; transition: all 0.3s ease;
    }
    .s2s-step.is-active .s2s-step-circle {
        background: var(--primary, #0056b3); color: #fff; border-color: var(--primary, #0056b3);
        box-shadow: 0 6px 16px -4px rgba(0, 86, 179, 0.4);
    }
    .s2s-step.is-done .s2s-step-circle {
        background: #ecfdf5; color: #059669; border-color: #a7f3d0;
    }
    .s2s-step-label {
        font-size: 11.5px; font-weight: 700; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.4px;
    }
    .s2s-step.is-active .s2s-step-label { color: var(--primary, #0056b3); }
    .s2s-step.is-done .s2s-step-label { color: #059669; }
    .s2s-step-line {
        flex: 1; height: 2px; background: #e2e8f0; margin: 0 6px 22px 6px; min-width: 20px;
        transition: background 0.3s ease;
    }
    .s2s-step-line.is-done { background: #a7f3d0; }

    @media (max-width: 576px) {
        .s2s-step-label { display: none; }
        .s2s-step-circle { width: 34px; height: 34px; font-size: 13px; }
        .s2s-step-line { margin-bottom: 0; }
    }
</style>
