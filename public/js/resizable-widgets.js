const ResizableWidget = {
    init() {
        this.element = this.el;
        this.resizing = false;
        this.startX = 0;
        this.startY = 0;
        this.startWidth = 0;
        this.startHeight = 0;
        
        // Add resize handle
        this.handle = document.createElement('div');
        this.handle.className = 'resize-handle absolute bottom-0 right-0 w-4 h-4 cursor-se-resize opacity-0 hover:opacity-100 transition';
        this.handle.style.cssText = 'position: absolute; bottom: 0; right: 0; width: 16px; height: 16px; cursor: se-resize; background: #3B82F6; opacity: 0; transition: opacity 0.2s; border-radius: 4px 0 4px 0;';
        this.element.style.position = 'relative';
        this.element.appendChild(this.handle);
        
        this.handle.addEventListener('mousedown', (e) => this.startResize(e));
        document.addEventListener('mousemove', (e) => this.resize(e));
        document.addEventListener('mouseup', () => this.stopResize());
        
        // Show/hide handle on hover
        this.element.addEventListener('mouseenter', () => {
            this.handle.style.opacity = '1';
        });
        this.element.addEventListener('mouseleave', () => {
            if (!this.resizing) {
                this.handle.style.opacity = '0';
            }
        });
    },
    
    startResize(e) {
        e.preventDefault();
        this.resizing = true;
        this.startX = e.clientX;
        this.startY = e.clientY;
        this.startWidth = parseInt(document.defaultView.getComputedStyle(this.element).width, 10);
        this.startHeight = parseInt(document.defaultView.getComputedStyle(this.element).height, 10);
    },
    
    resize(e) {
        if (!this.resizing) return;
        
        const width = this.startWidth + (e.clientX - this.startX);
        const height = this.startHeight + (e.clientY - this.startY);
        
        if (width > 200) {
            this.element.style.width = width + 'px';
        }
        if (height > 100) {
            this.element.style.height = height + 'px';
        }
    },
    
    stopResize() {
        this.resizing = false;
        // Save size via Livewire
        if (window.Livewire && this.element.dataset.widgetId) {
            this.$wire = window.Livewire.find(this.element.closest('[wire:id]')?.getAttribute('wire:id'));
            if (this.$wire) {
                this.$wire.call('updateWidgetSize', this.element.dataset.widgetId, this.element.offsetWidth, this.element.offsetHeight);
            }
        }
    }
};

// Initialize all resizable widgets
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-resizable]').forEach(el => {
        if (!el.alpineData) {
            el.resizableWidget = Object.create(ResizableWidget);
            el.resizableWidget.init.call({el, $wire: null});
        }
    });
});
