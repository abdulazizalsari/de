@props(['name'])
<svg viewBox="0 0 72 60" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round" stroke-linecap="round" aria-hidden="true">
    @switch($name)
        @case('ai-sales-assistants')
            <path fill="currentColor" d="M13 13h39q6 0 6 6v20q0 6-6 6H29L15 54v-9q-8 0-8-6V19q0-6 6-6Z"/>
            <rect x="15" y="21" width="32" height="16" rx="7" fill="var(--detail)" stroke="none"/>
            <path stroke-width="4" d="M25 28v3m12-3v3"/>
            <path fill="var(--light)" d="m55 3 3 10 10 3-10 3-3 10-3-10-10-3 10-3Z"/>
            @break
        @case('whatsapp-chat-automation')
            <path fill="currentColor" d="M41 42h12l10 8V38a16 16 0 0 0-22-23"/>
            <path fill="var(--detail)" d="M12 42a22 22 0 1 1 9 6L7 53Z"/>
            <path fill="var(--light)" d="M21 17q-7 4-2 13t14 11q7 1 8-6l-8-4-4 3-5-6 3-4-3-7Z"/>
            @break
        @case('crm-sales-automation')
            <path stroke-width="3" d="m6 29 17-15 14 6L61 5m-11 0h11v11"/>
            <rect x="9" y="36" width="11" height="17" rx="2" fill="var(--detail)"/>
            <rect x="28" y="28" width="11" height="25" rx="2" fill="var(--light)"/>
            <rect x="47" y="20" width="11" height="33" rx="2" fill="currentColor"/>
            @break
        @case('business-process-automation')
            <path stroke-width="3" d="M36 16v14M15 46V30h42v16"/>
            <rect x="24" y="5" width="24" height="17" rx="5" fill="currentColor"/>
            <rect x="4" y="38" width="22" height="17" rx="5" fill="var(--detail)"/>
            <rect x="46" y="38" width="22" height="17" rx="5" fill="var(--light)"/>
            <path d="m52 46 4 4 6-7"/>
            @break
        @case('programming-website-design')
            <rect x="5" y="8" width="52" height="39" rx="4" fill="var(--detail)"/>
            <path fill="currentColor" d="M6 18v-7l3-3h44l4 3v7Z"/>
            <path stroke="white" stroke-dasharray="1 4" d="M11 13h12"/>
            <path stroke-width="3" d="m22 26-7 7 7 7m14-14 7 7-7 7m-4-17-6 20"/>
            @break
        @case('websites-ecommerce')
            <rect x="5" y="8" width="52" height="39" rx="4" fill="var(--detail)"/>
            <path fill="currentColor" d="M6 18v-7l3-3h44l4 3v7Z"/>
            <path stroke="white" stroke-dasharray="1 4" d="M11 13h12"/>
            <path d="M13 27h20m-20 6h13"/>
            <path fill="var(--light)" d="M39 32h25l3 21H36Z"/>
            <path d="M46 37v-8a6 6 0 0 1 12 0v8"/>
            @break
        @default
            <path stroke-width="3" d="M25 5v50M36 5v50M47 5v50M10 19h52M10 30h52M10 41h52"/>
            <rect x="16" y="10" width="40" height="40" rx="8" fill="currentColor"/>
            <rect x="21" y="15" width="30" height="30" rx="5" fill="var(--detail)"/>
            <path d="m30 25-5 5 5 5m12-10 5 5-5 5m-4-13-4 16"/>
    @endswitch
</svg>
