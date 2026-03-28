<!-- 自定义确认弹窗组件 -->
<div x-data="confirmModal()" x-cloak>
    <!-- 遮罩层 -->
    <div x-show="open" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
         class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-50"></div>

    <!-- 弹窗内容 -->
    <div x-show="open" x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
         x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 scale-100"
         x-transition:leave-end="opacity-0 scale-95"
         class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md overflow-hidden" @click.away="cancel()">
            <!-- 图标区域 -->
            <div class="pt-6 pb-2 flex justify-center">
                <div :class="iconBg" class="w-16 h-16 rounded-full flex items-center justify-center">
                    <!-- 警告图标 (删除操作) -->
                    <template x-if="type === 'danger'">
                        <svg class="w-8 h-8 text-red-500" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
                        </svg>
                    </template>
                    <!-- 确认图标 (一般操作) -->
                    <template x-if="type === 'warning'">
                        <svg class="w-8 h-8 text-amber-500" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.879 7.519c1.171-1.025 3.071-1.025 4.242 0 1.172 1.025 1.172 2.687 0 3.712-.203.179-.43.326-.67.442-.745.361-1.45.999-1.45 1.827v.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 5.25h.008v.008H12v-.008Z" />
                        </svg>
                    </template>
                    <!-- 信息图标 -->
                    <template x-if="type === 'info'">
                        <svg class="w-8 h-8 text-blue-500" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m11.25 11.25.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z" />
                        </svg>
                    </template>
                </div>
            </div>

            <!-- 文字内容 -->
            <div class="px-6 pb-4 text-center">
                <h3 class="text-lg font-semibold text-slate-900" x-text="title"></h3>
                <p class="mt-2 text-sm text-slate-500" x-text="message"></p>
            </div>

            <!-- 按钮区域 -->
            <div class="px-6 pb-6 flex gap-3">
                <button @click="cancel()" type="button"
                        class="flex-1 px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-medium rounded-lg transition-colors cursor-pointer">
                    取消
                </button>
                <button @click="confirm()" type="button" :class="confirmBtnClass"
                        class="flex-1 px-4 py-2.5 text-white font-medium rounded-lg transition-colors cursor-pointer">
                    <span x-text="confirmText"></span>
                </button>
            </div>
        </div>
    </div>
</div>

<script>
function confirmModal() {
    return {
        open: false,
        title: '',
        message: '',
        type: 'danger',
        confirmText: '确定',
        resolvePromise: null,
        targetForm: null,

        get iconBg() {
            const classes = {
                danger: 'bg-red-100',
                warning: 'bg-amber-100',
                info: 'bg-blue-100'
            };
            return classes[this.type] || classes.danger;
        },

        get confirmBtnClass() {
            const classes = {
                danger: 'bg-red-500 hover:bg-red-600',
                warning: 'bg-amber-500 hover:bg-amber-600',
                info: 'bg-blue-500 hover:bg-blue-600'
            };
            return classes[this.type] || classes.danger;
        },

        show(options) {
            this.title = options.title || '确认操作';
            this.message = options.message || '确定要执行此操作吗？';
            this.type = options.type || 'danger';
            this.confirmText = options.confirmText || '确定';
            this.targetForm = options.form || null;
            this.open = true;

            return new Promise((resolve) => {
                this.resolvePromise = resolve;
            });
        },

        confirm() {
            this.open = false;
            if (this.resolvePromise) {
                this.resolvePromise(true);
            }
            if (this.targetForm) {
                this.targetForm.submit();
            }
        },

        cancel() {
            this.open = false;
            if (this.resolvePromise) {
                this.resolvePromise(false);
            }
        },

        init() {
            window.confirmModal = this;
        }
    };
}

function showConfirm(form, options) {
    if (window.confirmModal) {
        options.form = form;
        window.confirmModal.show(options);
    }
    return false;
}
</script>
