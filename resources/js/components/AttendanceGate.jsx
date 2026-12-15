export default function AttendanceGate({
  attendance,
  loading,
  error,
  busy,
  onCheckIn,
  onLogout,
  onRetry,
}) {
  const checkedOut = Boolean(attendance?.check_out_time);
  const formatTime = (time) => (time ? time.slice(0, 5) : '-');

  return (
    <div className="flex min-h-screen items-center justify-center bg-slate-100 px-4 py-8 dark:bg-slate-950">
      <section className="w-full max-w-lg rounded-2xl border border-slate-200 bg-white p-6 shadow-xl dark:border-slate-800 dark:bg-slate-900 sm:p-8">
        <p className="text-sm font-semibold uppercase tracking-wider text-sky-600 dark:text-sky-400">
          Kahuripan Tani
        </p>
        <h1 className="mt-3 text-2xl font-bold text-slate-900 dark:text-slate-100">
          {checkedOut ? 'Absensi hari ini selesai' : 'Absensi masuk'}
        </h1>
        <p className="mt-2 text-sm text-slate-600 dark:text-slate-400">
          {checkedOut
            ? 'Jam kerja Anda telah dicatat. Keluar dari aplikasi untuk mengakhiri sesi.'
            : 'Silakan absen masuk terlebih dahulu sebelum menggunakan fitur aplikasi.'}
        </p>

        {attendance && (
          <dl className="mt-6 grid grid-cols-2 gap-4 rounded-xl bg-slate-50 p-4 text-sm dark:bg-slate-800/70">
            <div>
              <dt className="text-slate-500 dark:text-slate-400">Absen masuk</dt>
              <dd className="mt-1 font-semibold text-slate-900 dark:text-slate-100">
                {formatTime(attendance.check_in_time)}
              </dd>
            </div>
            {checkedOut && (
              <div>
                <dt className="text-slate-500 dark:text-slate-400">Absen pulang</dt>
                <dd className="mt-1 font-semibold text-slate-900 dark:text-slate-100">
                  {formatTime(attendance.check_out_time)}
                </dd>
              </div>
            )}
          </dl>
        )}

        {error && (
          <p role="alert" className="mt-5 rounded-lg bg-rose-50 p-3 text-sm text-rose-700 dark:bg-rose-500/10 dark:text-rose-300">
            {error}
          </p>
        )}

        {loading ? (
          <p className="mt-6 text-sm text-slate-500 dark:text-slate-400">Memuat status absensi...</p>
        ) : error && !attendance ? (
          <button
            type="button"
            onClick={onRetry}
            className="mt-6 w-full rounded-lg bg-sky-600 px-4 py-3 font-semibold text-white hover:bg-sky-700"
          >
            Coba lagi
          </button>
        ) : checkedOut ? (
          <button
            type="button"
            onClick={onLogout}
            disabled={busy}
            className="mt-6 w-full rounded-lg bg-rose-600 px-4 py-3 font-semibold text-white hover:bg-rose-700 disabled:cursor-not-allowed disabled:opacity-60"
          >
            {busy ? 'Memproses...' : 'Keluar'}
          </button>
        ) : (
          <button
            type="button"
            onClick={onCheckIn}
            disabled={busy}
            className="mt-6 w-full rounded-lg bg-sky-600 px-4 py-3 font-semibold text-white hover:bg-sky-700 disabled:cursor-not-allowed disabled:opacity-60"
          >
            {busy ? 'Memproses...' : 'Absen Masuk'}
          </button>
        )}
      </section>
    </div>
  );
}
