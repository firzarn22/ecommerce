@props([
    'type' => 'success', // success|warning|error|info
    'message' => '',
    'timeout' => 4000, // ms
])

@php
    // Palet warna mengikuti gaya yang kamu kirim (hijau) lalu disesuaikan per tipe
    $palettes = [
        'success' => [
            'bg' => 'linear-gradient(135deg, #A0FFBF, #C8FFC8)',
            'text' => '#064420',
            'border' => '#00c853',
            'icon' => 'fa-circle-check',
            'iconC' => '#00b341',
        ],
        'warning' => [
            'bg' => 'linear-gradient(135deg, #FFF3B0, #FFE6A7)',
            'text' => '#5d3a00',
            'border' => '#ffb300',
            'icon' => 'fa-triangle-exclamation',
            'iconC' => '#ff8f00',
        ],
        'error' => [
            'bg' => 'linear-gradient(135deg, #FFB3B3, #FFD1D1)',
            'text' => '#6b0000',
            'border' => '#ff3b30',
            'icon' => 'fa-circle-xmark',
            'iconC' => '#ff3b30',
        ],
        'info' => [
            'bg' => 'linear-gradient(135deg, #B3E5FF, #D1F0FF)',
            'text' => '#00324d',
            'border' => '#03a9f4',
            'icon' => 'fa-circle-info',
            'iconC' => '#0288d1',
        ],
    ];
    $p = $palettes[$type] ?? $palettes['success'];
    $uid = 'flash_' . uniqid();
@endphp

<div id="{{ $uid }}" class="flash-message"
    style="
      position: fixed;
      top: 20px; right: 20px;
      background: {{ $p['bg'] }};
      color: {{ $p['text'] }};
      padding: 14px 24px;
      border-left: 6px solid {{ $p['border'] }};
      border-radius: 10px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      font-family: 'Poppins', sans-serif;
      font-weight: 500;
      z-index: 99999;
      display: flex; align-items: center; gap: 10px;
      opacity: 0; transform: translateY(-15px);
      transition: all .4s ease;">
    <i class="fa-solid {{ $p['icon'] }}" style="color: {{ $p['iconC'] }}; font-size: 1.2rem;"></i>
    <span>{{ $message }}</span>
    <button type="button" aria-label="Close"
        onclick="(function(id){const el=document.getElementById(id);if(!el)return;el.style.opacity=0;el.style.transform='translateY(-20px)';setTimeout(()=>el.remove(),400);})('{{ $uid }}')"
        style="margin-left:15px;background:none;border:none;color:{{ $p['text'] }};font-size:1.2rem;cursor:pointer;">&times;</button>
</div>

<script>
    (function() {
        const el = document.getElementById('{{ $uid }}');
        if (!el) return;

        // fade-in
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', enter);
        } else {
            enter();
        }

        function enter() {
            setTimeout(() => {
                el.style.opacity = 1;
                el.style.transform = 'translateY(0)';
            }, 100);
        }

        // auto hide
        setTimeout(() => {
            el.style.opacity = 0;
            el.style.transform = 'translateY(-20px)';
            setTimeout(() => el.remove(), 400);
        }, {{ (int) $timeout }});
    })();
</script>
