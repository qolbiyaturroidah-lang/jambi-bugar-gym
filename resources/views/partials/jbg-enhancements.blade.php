{{-- JBG Enhancements: Modal Ubah Password (Admin & Manajer) + Mobile Table Horizontal Scroll --}}
@auth
<div id="jbg-password-modal"
     x-data="{ open: {{ (session('open_password_modal') || $errors->has('current_password') || $errors->has('password')) ? 'true' : 'false' }} }"
     x-on:open-password-modal.window="open = true"
     x-on:keydown.escape.window="open = false"
     x-show="open"
     x-cloak
     style="display: none;"
     class="fixed inset-0 z-[90] flex items-center justify-center bg-slate-900/50 backdrop-blur-[1px] p-4">
    <div x-on:click.away="open = false"
         class="bg-white rounded-2xl shadow-2xl border border-slate-200 w-full max-w-md p-5 sm:p-6">
        <div class="flex items-center justify-between pb-3 mb-4 border-b border-slate-100">
            <div>
                <h3 class="text-base font-semibold text-slate-800">Ubah Password</h3>
                <p class="text-xs text-slate-500 mt-0.5">Akun: {{ auth()->user()->name ?? auth()->user()->username }}</p>
            </div>
            <button type="button"
                    x-on:click="open = false"
                    class="w-8 h-8 inline-flex items-center justify-center rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition"
                    aria-label="Tutup">
                ✕
            </button>
        </div>

        <form action="{{ route('profile.password.update') }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">Password Saat Ini</label>
                <input type="password"
                       name="current_password"
                       required
                       autocomplete="current-password"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-500">
                @error('current_password')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">Password Baru</label>
                <input type="password"
                       name="password"
                       required
                       minlength="6"
                       autocomplete="new-password"
                       placeholder="Minimal 6 karakter"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-500">
                @error('password')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">Konfirmasi Password Baru</label>
                <input type="password"
                       name="password_confirmation"
                       required
                       minlength="6"
                       autocomplete="new-password"
                       placeholder="Ulangi password baru"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-500">
            </div>

            <div class="flex items-center justify-end gap-2 pt-2">
                <button type="button"
                        x-on:click="open = false"
                        class="px-4 py-2 text-sm font-medium text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-lg transition">
                    Batal
                </button>
                <button type="submit"
                        class="px-4 py-2 text-sm font-medium text-white bg-emerald-600 hover:bg-emerald-700 rounded-lg transition">
                    Simpan Password
                </button>
            </div>
        </form>
    </div>
</div>
@endauth

<style>
    .jbg-table-scroll {
        width: 100%;
        max-width: 100%;
        overflow-x: auto !important;
        -webkit-overflow-scrolling: touch;
    }
    .jbg-swipe-hint {
        display: none;
    }
    @media (max-width: 767px) {
        .jbg-swipe-hint {
            display: block;
            padding: 0.375rem 0.75rem;
            font-size: 11px;
            color: #64748b;
            background-color: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
        }
        .jbg-table-scroll > table.jbg-min-md {
            min-width: 560px !important;
        }
        .jbg-table-scroll > table.jbg-min-lg {
            min-width: 760px !important;
        }
        .jbg-table-scroll th:last-child,
        .jbg-table-scroll td:last-child {
            white-space: nowrap;
        }
    }
</style>

<script>
(function () {
    function enhanceTables() {
        document.querySelectorAll('table').forEach(function (table) {
            if (table.dataset.jbgScrollReady === '1') return;

            var cols = table.querySelectorAll('thead th').length;
            if (!cols) {
                var firstRow = table.querySelector('tr');
                cols = firstRow ? firstRow.children.length : 0;
            }
            if (cols < 3) return;

            table.dataset.jbgScrollReady = '1';

            var parent = table.parentElement;
            var scrollContainer = parent;

            if (!parent || !parent.classList.contains('overflow-x-auto')) {
                var wrapper = document.createElement('div');
                wrapper.className = 'w-full overflow-x-auto jbg-table-scroll';
                parent.insertBefore(wrapper, table);
                wrapper.appendChild(table);
                scrollContainer = wrapper;
            } else {
                parent.classList.add('jbg-table-scroll');
            }

            if (cols >= 6) {
                table.classList.add('jbg-min-lg');
            } else if (cols >= 4) {
                table.classList.add('jbg-min-md');
            }

            if (scrollContainer && scrollContainer.parentElement && !scrollContainer.previousElementSibling?.classList?.contains('jbg-swipe-hint')) {
                var hint = document.createElement('div');
                hint.className = 'jbg-swipe-hint';
                hint.textContent = '← Geser tabel ke samping untuk melihat detail & tombol aksi →';
                scrollContainer.parentElement.insertBefore(hint, scrollContainer);
            }
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', enhanceTables);
    } else {
        enhanceTables();
    }

    var observer = new MutationObserver(function () {
        enhanceTables();
    });
    observer.observe(document.documentElement, { childList: true, subtree: true });
})();
</script>
