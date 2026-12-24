@if(session('success'))
    <div class="alert-success">
        {{ session('success') }}
    </div>
@endif
@if(session('error'))
    <div class="alert-error" style="background:#fee2e2;color:#991b1b;padding:10px 14px;border-radius:4px;margin-bottom:14px;border:1px solid #fca5a5;">
        {{ session('error') }}
    </div>
@endif
