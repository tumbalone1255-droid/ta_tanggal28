<div class="floating-action-menu">
    @auth
        @if(auth()->user()->role === 'admin' || auth()->user()->role === 'supervisor')
            <div class="fab-container">
                <button class="fab-button main-button">
                    <i class="fas fa-plus"></i>
                </button>
                <div class="sub-buttons">
                    <a href="{{ route('purchase-requests.index') }}" class="fab-button sub-button" data-tooltip="Purchase Request">
                        <i class="fas fa-file-alt"></i>
                    </a>
                    <a href="{{ route('purchase-orders.index') }}" class="fab-button sub-button" data-tooltip="Purchase Order">
                        <i class="fas fa-list"></i>
                    </a>
                    <a href="{{ route('goods-receipts.index') }}" class="fab-button sub-button" data-tooltip="Goods Receipt">
                        <i class="fas fa-truck"></i>
                    </a>
                </div>
            </div>
        @endif
    @endauth
</div>

<style>
.floating-action-menu {
    position: fixed;
    bottom: 30px;
    right: 30px;
    z-index: 1000;
}

.fab-container {
    position: relative;
}

.fab-button {
    width: 56px;
    height: 56px;
    border-radius: 50%;
    border: none;
    box-shadow: 0 2px 4px rgba(0,0,0,0.2);
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
    transition: transform 0.2s;
}

.main-button {
    background-color: #2196F3;
    color: white;
}

.sub-buttons {
    position: absolute;
    bottom: 70px;
    right: 0;
    display: none;
    flex-direction: column;
    gap: 16px;
}

.sub-button {
    background-color: white;
    color: #333;
    text-decoration: none;
}

.sub-button:hover {
    transform: scale(1.1);
    background-color: #f5f5f5;
}

.fab-button[data-tooltip]:before {
    content: attr(data-tooltip);
    position: absolute;
    right: 70px;
    background-color: #333;
    color: white;
    padding: 5px 10px;
    border-radius: 4px;
    font-size: 14px;
    white-space: nowrap;
    opacity: 0;
    transition: opacity 0.2s;
}

.fab-button[data-tooltip]:hover:before {
    opacity: 1;
}

.fab-container:hover .sub-buttons {
    display: flex;
}

.fab-container:hover .main-button {
    transform: rotate(45deg);
}
</style>