<section class="ac-card ac-bank-card">
    <div class="ac-card-head">
        <span class="ac-card-ico">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                <path d="M3 10h18M5 10V20M9 10V20M15 10V20M19 10V20M3 20h18M12 3L2 8h20L12 3z"/>
            </svg>
        </span>
        <div>
            <h3>Rekening Bank Marketplace</h3>
            <p>Kelola rekening tujuan transfer yang akan ditampilkan kepada pembeli saat melakukan pembayaran manual.</p>
        </div>
    </div>

    <div class="ac-card-body">
        <div class="ac-bank-info">
            <strong>Perhatian</strong>
            <p>Rekening di bagian ini adalah rekening milik marketplace, bukan rekening pribadi penjual. Hanya rekening aktif yang akan muncul pada halaman pembayaran pembeli.</p>
        </div>

        <h4 class="ac-bank-title">Tambah Rekening Marketplace</h4>

        <form method="POST" action="{{ route('admin.account.bank-accounts.store') }}" class="ac-form">
            @csrf

            <div class="ac-field">
                <label for="market_bank_name">Nama Bank</label>
                <input id="market_bank_name" name="bank_name" type="text"
                    value="{{ old('bank_name') }}" placeholder="Contoh: BCA"
                    maxlength="100" required class="ac-input ac-bank-input @error('bank_name') invalid @enderror">
                @error('bank_name') <span class="ac-error">{{ $message }}</span> @enderror
            </div>

            <div class="ac-field">
                <label for="market_account_number">Nomor Rekening</label>
                <input id="market_account_number" name="account_number" type="text"
                    value="{{ old('account_number') }}" placeholder="Masukkan nomor rekening"
                    maxlength="50" required class="ac-input ac-bank-input @error('account_number') invalid @enderror">
                @error('account_number') <span class="ac-error">{{ $message }}</span> @enderror
            </div>

            <div class="ac-field">
                <label for="market_account_holder">Nama Pemilik Rekening</label>
                <input id="market_account_holder" name="account_holder" type="text"
                    value="{{ old('account_holder') }}" placeholder="Nama sesuai buku rekening"
                    maxlength="150" required class="ac-input ac-bank-input @error('account_holder') invalid @enderror">
                @error('account_holder') <span class="ac-error">{{ $message }}</span> @enderror
            </div>

            <div class="ac-field">
                <label for="market_branch_name">Cabang Bank (Opsional)</label>
                <input id="market_branch_name" name="branch_name" type="text"
                    value="{{ old('branch_name') }}" placeholder="Contoh: Medan"
                    maxlength="100" class="ac-input ac-bank-input @error('branch_name') invalid @enderror">
                @error('branch_name') <span class="ac-error">{{ $message }}</span> @enderror
            </div>

            <button type="submit" class="ac-btn">
                <span>+ Tambahkan Rekening</span>
            </button>
        </form>

        <div class="ac-bank-divider"></div>

        <h4 class="ac-bank-title">Daftar Rekening Marketplace</h4>

        @forelse ($bankAccounts as $account)
            <div class="ac-bank-item">
                <div class="ac-bank-item-top">
                    <div>
                        <strong>{{ $account->bank_name }}</strong>
                        <span class="ac-bank-number">{{ $account->account_number }}</span>
                        <span class="ac-bank-holder">{{ $account->account_holder }}</span>
                        @if ($account->branch_name)
                            <span class="ac-bank-holder">Cabang: {{ $account->branch_name }}</span>
                        @endif
                    </div>

                    <span class="ac-bank-status {{ $account->is_active ? 'active' : 'inactive' }}">
                        {{ $account->is_active ? 'Aktif' : 'Nonaktif' }}
                    </span>
                </div>

                <details class="ac-bank-edit">
                    <summary>Edit informasi rekening</summary>

                    <form method="POST"
                        action="{{ route('admin.account.bank-accounts.update', $account->id) }}"
                        class="ac-form ac-bank-edit-form">
                        @csrf
                        @method('PUT')

                        <div class="ac-field">
                            <label>Nama Bank</label>
                            <input name="bank_name" type="text" value="{{ $account->bank_name }}"
                                maxlength="100" required class="ac-input ac-bank-input">
                        </div>

                        <div class="ac-field">
                            <label>Nomor Rekening</label>
                            <input name="account_number" type="text" value="{{ $account->account_number }}"
                                maxlength="50" required class="ac-input ac-bank-input">
                        </div>

                        <div class="ac-field">
                            <label>Nama Pemilik Rekening</label>
                            <input name="account_holder" type="text" value="{{ $account->account_holder }}"
                                maxlength="150" required class="ac-input ac-bank-input">
                        </div>

                        <div class="ac-field">
                            <label>Cabang Bank (Opsional)</label>
                            <input name="branch_name" type="text" value="{{ $account->branch_name }}"
                                maxlength="100" class="ac-input ac-bank-input">
                        </div>

                        <button type="submit" class="ac-btn">Simpan Perubahan</button>
                    </form>
                </details>

                <form method="POST"
                    action="{{ route('admin.account.bank-accounts.toggle', $account->id) }}"
                    class="ac-bank-toggle">
                    @csrf
                    @method('PATCH')

                    <button type="submit" class="ac-bank-toggle-btn">
                        {{ $account->is_active ? 'Nonaktifkan Rekening' : 'Aktifkan Rekening' }}
                    </button>
                </form>
            </div>
        @empty
            <div class="ac-bank-empty">
                <strong>Belum ada rekening marketplace.</strong>
                <p>Tambahkan rekening tujuan transfer di atas. Setelah rekening diaktifkan, pembeli dapat melihatnya pada halaman pembayaran.</p>
            </div>
        @endforelse
    </div>
</section>

<style>
.ac-bank-card { grid-column: 1 / -1; }
.ac-bank-info { padding: 14px 16px; margin-bottom: 22px; border-radius: 12px; background: #FFF8ED; border: 1px solid #F3DFC0; }
.ac-bank-info strong { display: block; color: #8A5417; font-size: .84rem; }
.ac-bank-info p { margin-top: 5px; color: #765B3B; font-size: .78rem; line-height: 1.6; }
.ac-bank-title { margin: 0 0 16px; font-size: .92rem; font-weight: 800; color: #374151; }
.ac-bank-input { padding-left: 15px; }
.ac-bank-divider { height: 1px; margin: 28px 0; background: var(--line); }
.ac-bank-item { padding: 18px; margin-bottom: 14px; border: 1px solid var(--line); border-radius: 14px; background: #FCFCFD; }
.ac-bank-item-top { display: flex; justify-content: space-between; align-items: flex-start; gap: 12px; }
.ac-bank-item-top strong, .ac-bank-number, .ac-bank-holder { display: block; }
.ac-bank-item-top strong { font-size: .95rem; }
.ac-bank-number { margin-top: 5px; font-size: .9rem; font-weight: 700; letter-spacing: .04em; }
.ac-bank-holder { margin-top: 4px; color: var(--mut); font-size: .78rem; }
.ac-bank-status { padding: 5px 10px; border-radius: 999px; font-size: .7rem; font-weight: 800; white-space: nowrap; }
.ac-bank-status.active { color: #15703A; background: #EAF8EF; }
.ac-bank-status.inactive { color: #7B6470; background: #F0ECEF; }
.ac-bank-edit { margin-top: 16px; }
.ac-bank-edit summary { cursor: pointer; color: var(--rw-d); font-size: .8rem; font-weight: 700; }
.ac-bank-edit-form { margin-top: 16px; }
.ac-bank-toggle { margin-top: 12px; }
.ac-bank-toggle-btn { padding: 9px 13px; border: 1px solid var(--rw-line); border-radius: 9px; color: var(--rw-d); background: #fff; font: inherit; font-size: .77rem; font-weight: 700; cursor: pointer; }
.ac-bank-toggle-btn:hover { background: var(--rw-soft); }
.ac-bank-empty { padding: 20px; border: 1px dashed var(--rw-line); border-radius: 12px; text-align: center; }
.ac-bank-empty strong { font-size: .86rem; }
.ac-bank-empty p { margin-top: 7px; color: var(--mut); font-size: .78rem; line-height: 1.6; }
</style>
