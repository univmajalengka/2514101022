<?php $pageTitle = 'Kelola Booking'; ?>
<main class="container page-section">
    <div class="admin-heading">
        <div>
            <p class="eyebrow">Panel Admin</p>
            <h1>Kelola booking.</h1>
        </div>
        <a class="back-link" href="<?= url('admin') ?>">← Dashboard</a>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Pemesan</th>
                    <th>Destinasi</th>
                    <th>Tanggal</th>
                    <th>Total</th>
                    <th>Bukti</th>
                    <th>Pembaruan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($data['bookings'] as $booking): ?>
                    <tr>
                        <td><strong><?= e($booking['booking_code']) ?></strong></td>
                        <td><?= e($booking['user_name']) ?><br><small><?= e($booking['email']) ?></small></td>
                        <td><?= e($booking['destination_name']) ?></td>
                        <td><?= date('d M Y', strtotime($booking['visit_date'])) ?><br><?= (int) $booking['quantity'] ?> tiket</td>
                        <td><?= rupiah((int) $booking['total_price']) ?></td>
                        <td>
                            <?php if ($booking['proof_path']): ?>
                                <a class="text-link" href="<?= asset($booking['proof_path']) ?>" target="_blank">Lihat bukti</a>
                            <?php else: ?>
                                Belum ada
                            <?php endif; ?>
                        </td>
                        <td>
                            <form method="post" class="compact-form">
                                <input type="hidden" name="action" value="update_booking">
                                <input type="hidden" name="_csrf" value="<?= csrf_token() ?>">
                                <input type="hidden" name="booking_id" value="<?= (int) $booking['id'] ?>">
                                <select name="payment_status">
                                    <option value="unpaid" <?= $booking['payment_status'] === 'unpaid' ? 'selected' : '' ?>>Belum bayar</option>
                                    <option value="waiting_verification" <?= $booking['payment_status'] === 'waiting_verification' ? 'selected' : '' ?>>Menunggu verifikasi</option>
                                    <option value="paid" <?= $booking['payment_status'] === 'paid' ? 'selected' : '' ?>>Lunas</option>
                                    <option value="rejected" <?= $booking['payment_status'] === 'rejected' ? 'selected' : '' ?>>Ditolak</option>
                                </select>
                                <select name="status">
                                    <option value="pending" <?= $booking['status'] === 'pending' ? 'selected' : '' ?>>Pending</option>
                                    <option value="confirmed" <?= $booking['status'] === 'confirmed' ? 'selected' : '' ?>>Terkonfirmasi</option>
                                    <option value="completed" <?= $booking['status'] === 'completed' ? 'selected' : '' ?>>Selesai</option>
                                    <option value="cancelled" <?= $booking['status'] === 'cancelled' ? 'selected' : '' ?>>Dibatalkan</option>
                                </select>
                                <button class="button tiny" type="submit">Simpan</button>
                            </form>
                        </td>
                        <td>
                            <form method="post" class="delete-form">
                                <input type="hidden" name="action" value="delete_booking">
                                <input type="hidden" name="_csrf" value="<?= csrf_token() ?>">
                                <input type="hidden" name="booking_id" value="<?= (int) $booking['id'] ?>">
                                <button class="danger-link delete-btn" type="button">Hapus</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</main>

<!-- Custom Modal Confirmation -->
<div id="custom-delete-modal" class="custom-modal-overlay" style="display: none;">
    <div class="custom-modal-card">
        <div class="custom-modal-icon">⚠️</div>
        <h3>Konfirmasi Hapus</h3>
        <p>Hapus data booking ini secara permanen? Tindakan ini tidak dapat dibatalkan.</p>
        <div class="custom-modal-actions">
            <button type="button" class="button ghost small" id="modal-cancel-btn">Batal</button>
            <button type="button" class="button small danger-button" id="modal-confirm-btn">Ya, Hapus</button>
        </div>
    </div>
</div>

<style>
.custom-modal-overlay {
    position: fixed;
    inset: 0;
    background: rgba(23, 50, 34, 0.55);
    backdrop-filter: blur(6px);
    z-index: 9999;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
    animation: fadeIn 0.2s ease;
}
.custom-modal-card {
    background: #fff;
    border-radius: 24px;
    padding: 32px;
    width: min(100%, 420px);
    box-shadow: 0 20px 40px rgba(23, 50, 34, 0.2);
    border: 1px solid var(--line);
    text-align: center;
    animation: scaleUp 0.2s ease;
}
.custom-modal-icon {
    font-size: 38px;
    margin-bottom: 12px;
}
.custom-modal-card h3 {
    margin-bottom: 10px;
    color: var(--forest);
    font-size: 24px;
}
.custom-modal-card p {
    color: var(--muted);
    margin-bottom: 24px;
    font-size: 15px;
}
.custom-modal-actions {
    display: flex;
    gap: 12px;
    justify-content: center;
}
.danger-button {
    background: #a52d2d !important;
    color: #fff !important;
}
.danger-button:hover {
    background: #862323 !important;
}
@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}
@keyframes scaleUp {
    from { transform: scale(0.95); opacity: 0; }
    to { transform: scale(1); opacity: 1; }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const modal = document.getElementById('custom-delete-modal');
    const cancelBtn = document.getElementById('modal-cancel-btn');
    const confirmBtn = document.getElementById('modal-confirm-btn');
    let activeForm = null;

    document.querySelectorAll('.delete-btn').forEach(btn => {
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            activeForm = btn.closest('form');
            modal.style.display = 'flex';
        });
    });

    cancelBtn.addEventListener('click', () => {
        modal.style.display = 'none';
        activeForm = null;
    });

    modal.addEventListener('click', (e) => {
        if (e.target === modal) {
            modal.style.display = 'none';
            activeForm = null;
        }
    });

    confirmBtn.addEventListener('click', () => {
        if (activeForm) {
            activeForm.submit();
        }
    });
});
</script>
