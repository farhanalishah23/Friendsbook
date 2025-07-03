<style>
    .vtx-alert {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 12px 16px;
        border-radius: 6px;
        margin-bottom: 16px;
        font-size: 14px;
        font-weight: 500;
        border: 1px solid transparent;
        animation: fadeIn 0.3s ease-in-out;
    }

    .vtx-success {
        background-color: #d1f7d6;
        color: #187a28;
        border-color: #a0e9a9;
    }

    .vtx-error {
        background-color: #fddede;
        color: #a83232;
        border-color: #f5b1b1;
    }

    .vtx-warning {
        background-color: #fff3cd;
        color: #856404;
        border-color: #ffeeba;
    }

    .vtx-info {
        background-color: #d1ecf1;
        color: #0c5460;
        border-color: #bee5eb;
    }

    .vtx-close {
        background: none;
        border: none;
        color: inherit;
        font-size: 20px;
        font-weight: bold;
        cursor: pointer;
        padding: 0 8px;
        line-height: 1;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(-6px); }
        to   { opacity: 1; transform: translateY(0); }
    }
</style>

@if (session('success'))
    <div class="vtx-alert vtx-success">
        <span>{{ session('success') }}</span>
        <button class="vtx-close" onclick="this.parentElement.remove();">&times;</button>
    </div>
@endif

@if (session('error'))
    <div class="vtx-alert vtx-error">
        <span>{{ session('error') }}</span>
        <button class="vtx-close" onclick="this.parentElement.remove();">&times;</button>
    </div>
@endif

@if (session('warning'))
    <div class="vtx-alert vtx-warning">
        <span>{{ session('warning') }}</span>
        <button class="vtx-close" onclick="this.parentElement.remove();">&times;</button>
    </div>
@endif

@if (session('info'))
    <div class="vtx-alert vtx-info">
        <span>{{ session('info') }}</span>
        <button class="vtx-close" onclick="this.parentElement.remove();">&times;</button>
    </div>
@endif
