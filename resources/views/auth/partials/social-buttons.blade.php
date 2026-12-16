@php
    $actionText = $actionLabel ?? 'Continue';
@endphp

<div class="mb-3.5">
    <div class="grid grid-cols-3 gap-2">
        <button type="button"
                onclick="showSocialDemo('Google')"
                class="flex cursor-pointer items-center justify-center gap-2 rounded-xl border border-[#dce4f0] bg-white px-3 py-2 text-xs font-bold text-[#1e293b] shadow-2xs transition hover:border-[#cbd5e1] hover:bg-slate-50">
            <i class="fa-brands fa-google text-[#ea4335]"></i>
            <span>Google</span>
        </button>

        <button type="button"
                onclick="showSocialDemo('LinkedIn')"
                class="flex cursor-pointer items-center justify-center gap-2 rounded-xl border border-[#dce4f0] bg-white px-3 py-2 text-xs font-bold text-[#1e293b] shadow-2xs transition hover:border-[#0a66c2]/40 hover:bg-[#f0f7ff]">
            <i class="fa-brands fa-linkedin text-[#0a66c2]"></i>
            <span>LinkedIn</span>
        </button>

        <button type="button"
                onclick="showSocialDemo('GitHub')"
                class="flex cursor-pointer items-center justify-center gap-2 rounded-xl border border-[#dce4f0] bg-white px-3 py-2 text-xs font-bold text-[#1e293b] shadow-2xs transition hover:border-slate-400 hover:bg-slate-50">
            <i class="fa-brands fa-github text-[#0f172a]"></i>
            <span>GitHub</span>
        </button>
    </div>

    <div id="socialDemoNotice"
         class="mt-2 hidden items-center gap-2 rounded-xl border border-amber-200 bg-amber-50 px-3 py-1.5 text-[11px] font-semibold text-amber-800">
        <i class="fa-solid fa-circle-info text-amber-600"></i>
        <span id="socialDemoText"></span>
    </div>

    <div class="relative my-3.5 flex items-center">
        <div class="flex-grow border-t border-[#e5ecf6]"></div>
        <span class="mx-3 shrink-0 text-[10px] font-extrabold uppercase tracking-wider text-[#94a3b8]">
            Or {{ strtolower($actionText) }} with email
        </span>
        <div class="flex-grow border-t border-[#e5ecf6]"></div>
    </div>
</div>

@once
@push('scripts')
<script>
    function showSocialDemo(provider) {
        const notice = document.getElementById('socialDemoNotice');
        const text = document.getElementById('socialDemoText');
        if (!notice || !text) return;

        text.textContent = provider + ' login is a demo preview — social OAuth integration will be added next.';
        notice.classList.remove('hidden');
        notice.classList.add('flex');
    }
</script>
@endpush
@endonce
