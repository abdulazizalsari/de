<style>
.de-settings {max-width:42rem;border:1px solid #05966938;border-radius:18px;padding:22px;background:white;color:#064e3b;font:500 16px/1.55 'Readex Pro',system-ui,sans-serif}
.dark .de-settings {color:#d1fae5;background:#062f2b}
.de-settings label {min-height:68px;display:flex;align-items:center;justify-content:space-between;gap:16px;cursor:pointer;border-block-end:1px solid #05966928}
.de-settings input {appearance:none;display:grid;place-content:center start;cursor:pointer;width:50px;height:28px;flex:none;background:#586a65;border-radius:999px;border:0;padding:3px;box-sizing:border-box}
.de-settings input:checked {background:#047857}
.de-settings input::before {content:"";width:22px;height:22px;border-radius:50%;background:white}
.de-settings input:checked::before {margin-inline-start:22px}
.de-settings button {display:block;margin-block-start:20px;background:#064e3b;color:white;border:0;border-radius:12px;padding:12px 22px;min-height:44px;font:inherit;cursor:pointer}
.de-settings :focus-visible {outline:3px solid #059669;outline-offset:3px}
</style>
<div class="de-settings" dir="ltr">
    @foreach(['cursor' => 'Desktop/laptop custom cursor', 'touch' => 'Mobile touch effect'] as $property => $label)
        <label>{{ $label }}
            <input type="checkbox" role="switch" wire:model="{{ $property }}" @checked($$property)>
        </label>
    @endforeach
    <button type="submit" wire:loading.attr="disabled">Save changes</button>
</div>
