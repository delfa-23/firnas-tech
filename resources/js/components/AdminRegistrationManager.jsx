import { useEffect, useRef, useState } from 'react';

const educationLevels = ['Preschool', 'SD', 'SMP', 'SMA'];
const registrationStatuses = ['pending', 'verified', 'rejected'];
const statusLabels = {
    pending: 'Menunggu verifikasi',
    verified: 'Terverifikasi',
    rejected: 'Ditolak',
};
const statusClasses = {
    pending: 'bg-amber-100 text-amber-900',
    verified: 'bg-emerald-100 text-emerald-900',
    rejected: 'bg-rose-100 text-rose-900',
};
const fieldClass =
    'w-full rounded-xl border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-900 outline-none transition focus:border-[#0757df] focus:ring-2 focus:ring-[#0757df]/15';

function responseMessage(payload, fallback) {
    const validationMessages = Object.values(payload?.errors || {}).flat();

    return validationMessages[0] || payload?.message || fallback;
}

async function readJsonResponse(response, fallback) {
    let payload;

    try {
        payload = await response.json();
    } catch {
        throw new Error('Server mengirim respons yang tidak dapat dibaca.');
    }

    if (!response.ok) {
        throw new Error(responseMessage(payload, fallback));
    }

    return payload;
}

function formatDate(value) {
    if (!value) {
        return '—';
    }

    const dateValue = value.length === 10 ? `${value}T00:00:00` : value;
    const date = new Date(dateValue);

    if (Number.isNaN(date.getTime())) {
        return value;
    }

    return date.toLocaleString('id-ID', {
        dateStyle: 'medium',
        ...(value.length === 10 ? {} : { timeStyle: 'short' }),
    });
}

function StatusBadge({ status }) {
    return (
        <span
            className={`inline-flex w-fit items-center rounded-full px-3 py-1 text-xs font-bold ${statusClasses[status] || 'bg-slate-100 text-slate-700'}`}
        >
            {statusLabels[status] || status}
        </span>
    );
}

function DetailField({ label, value }) {
    return (
        <div className="grid content-start gap-1.5 rounded-xl bg-slate-50 p-3">
            <dt className="text-xs font-semibold text-slate-500">{label}</dt>
            <dd className="break-words text-sm font-medium leading-6 text-slate-900">{value || '—'}</dd>
        </div>
    );
}

function RegistrationSummary({ registration, onOpen }) {
    return (
        <article className="grid gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm md:hidden">
            <div className="flex items-start justify-between gap-3">
                <div className="grid gap-1">
                    <p className="font-bold text-[#122b53]">{registration.student_name}</p>
                    <code className="break-all text-xs text-slate-500">{registration.registration_code}</code>
                </div>
                <StatusBadge status={registration.status} />
            </div>
            <div className="flex items-center justify-between gap-3 text-sm text-slate-600">
                <span>Jenjang {registration.education_level}</span>
                <span>{formatDate(registration.created_at)}</span>
            </div>
            <button
                type="button"
                onClick={onOpen}
                className="w-full rounded-xl border border-[#0757df]/20 px-4 py-2.5 text-sm font-bold text-[#0757df] transition hover:bg-blue-50"
            >
                Lihat detail
            </button>
        </article>
    );
}

export default function AdminRegistrationManager({
    listEndpoint,
    detailTemplate,
    updateTemplate,
    exportEndpoint,
}) {
    const [searchInput, setSearchInput] = useState('');
    const [search, setSearch] = useState('');
    const [educationLevel, setEducationLevel] = useState('');
    const [status, setStatus] = useState('');
    const [page, setPage] = useState(1);
    const [refreshKey, setRefreshKey] = useState(0);
    const [registrations, setRegistrations] = useState([]);
    const [pagination, setPagination] = useState({ current_page: 1, last_page: 1, total: 0 });
    const [isLoading, setIsLoading] = useState(true);
    const [listError, setListError] = useState('');
    const [activeRegistration, setActiveRegistration] = useState(null);
    const [isDetailOpen, setIsDetailOpen] = useState(false);
    const [isDetailLoading, setIsDetailLoading] = useState(false);
    const [detailError, setDetailError] = useState('');
    const [actionMessage, setActionMessage] = useState('');
    const [adminNotes, setAdminNotes] = useState('');
    const [isUpdating, setIsUpdating] = useState(false);
    const detailRequestController = useRef(null);

    useEffect(() => {
        const timer = window.setTimeout(() => {
            setSearch(searchInput.trim());
            setPage(1);
        }, 250);

        return () => window.clearTimeout(timer);
    }, [searchInput]);

    useEffect(() => () => detailRequestController.current?.abort(), []);

    useEffect(() => {
        const controller = new AbortController();
        const parameters = new URLSearchParams({ page: String(page) });

        if (search) {
            parameters.set('search', search);
        }

        if (educationLevel) {
            parameters.set('education_level', educationLevel);
        }

        if (status) {
            parameters.set('status', status);
        }

        async function loadRegistrations() {
            setIsLoading(true);
            setListError('');

            try {
                const response = await fetch(`${listEndpoint}?${parameters.toString()}`, {
                    headers: { Accept: 'application/json' },
                    signal: controller.signal,
                });
                const payload = await readJsonResponse(response, 'Data pendaftar tidak dapat dimuat.');

                setRegistrations(payload.data || []);
                setPagination(
                    payload.meta || {
                        current_page: 1,
                        last_page: 1,
                        total: payload.data?.length || 0,
                    },
                );
            } catch (error) {
                if (!controller.signal.aborted) {
                    setListError(
                        error instanceof Error
                            ? error.message
                            : 'Data pendaftar tidak dapat dimuat. Silakan coba kembali.',
                    );
                }
            } finally {
                if (!controller.signal.aborted) {
                    setIsLoading(false);
                }
            }
        }

        loadRegistrations();

        return () => controller.abort();
    }, [listEndpoint, search, educationLevel, status, page, refreshKey]);

    const exportParameters = new URLSearchParams();

    if (search) {
        exportParameters.set('search', search);
    }

    if (educationLevel) {
        exportParameters.set('education_level', educationLevel);
    }

    if (status) {
        exportParameters.set('status', status);
    }

    const exportHref = exportParameters.size > 0
        ? `${exportEndpoint}?${exportParameters.toString()}`
        : exportEndpoint;

    function detailUrl(template, registrationId) {
        return template.replace('__ID__', encodeURIComponent(String(registrationId)));
    }

    async function openRegistration(registration) {
        detailRequestController.current?.abort();
        const controller = new AbortController();
        detailRequestController.current = controller;
        setIsDetailOpen(true);
        setIsDetailLoading(true);
        setActiveRegistration(null);
        setAdminNotes('');
        setDetailError('');
        setActionMessage('');

        try {
            const response = await fetch(detailUrl(detailTemplate, registration.id), {
                headers: { Accept: 'application/json' },
                signal: controller.signal,
            });
            const payload = await readJsonResponse(response, 'Detail pendaftar tidak dapat dimuat.');

            if (!controller.signal.aborted) {
                setActiveRegistration(payload.data);
                setAdminNotes(payload.data.admin_notes || '');
            }
        } catch (error) {
            if (!controller.signal.aborted) {
                setDetailError(
                    error instanceof Error
                        ? error.message
                        : 'Detail pendaftar tidak dapat dimuat. Silakan coba kembali.',
                );
            }
        } finally {
            if (!controller.signal.aborted) {
                setIsDetailLoading(false);
            }
        }
    }

    function closeDetail() {
        detailRequestController.current?.abort();
        setIsDetailOpen(false);
        setActiveRegistration(null);
        setDetailError('');
        setActionMessage('');
    }

    async function updateRegistrationStatus(nextStatus) {
        if (!activeRegistration || isUpdating) {
            return;
        }

        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

        if (!csrfToken) {
            setDetailError('Token keamanan tidak tersedia. Muat ulang halaman sebelum mencoba kembali.');

            return;
        }

        setIsUpdating(true);
        setDetailError('');
        setActionMessage('');

        try {
            const response = await fetch(detailUrl(updateTemplate, activeRegistration.id), {
                method: 'PATCH',
                headers: {
                    Accept: 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({
                    status: nextStatus,
                    admin_notes: adminNotes,
                }),
            });
            const payload = await readJsonResponse(response, 'Status pendaftaran tidak dapat diperbarui.');

            setActiveRegistration(payload.data);
            setAdminNotes(payload.data.admin_notes || '');
            setActionMessage(payload.message || 'Status pendaftaran berhasil diperbarui.');
            setRefreshKey((current) => current + 1);
        } catch (error) {
            setDetailError(
                error instanceof Error
                    ? error.message
                    : 'Status pendaftaran tidak dapat diperbarui. Silakan coba kembali.',
            );
        } finally {
            setIsUpdating(false);
        }
    }

    function changeEducationLevel(event) {
        setEducationLevel(event.target.value);
        setPage(1);
    }

    function changeStatus(event) {
        setStatus(event.target.value);
        setPage(1);
    }

    return (
        <section className="grid gap-5" aria-label="Manajemen pendaftar SPMB">
            <div className="grid gap-4 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
                <div className="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <div className="grid gap-1">
                        <h2 className="text-lg font-bold text-[#122b53]">Daftar pendaftar</h2>
                        <p className="text-sm text-slate-600">
                            {Number(pagination.total || 0).toLocaleString('id-ID')} data sesuai filter
                        </p>
                    </div>
                    <a
                        href={exportHref}
                        className="inline-flex min-h-11 items-center justify-center rounded-xl bg-[#0757df] px-4 py-2.5 text-sm font-bold text-white transition hover:bg-[#0648bb]"
                    >
                        Ekspor CSV
                    </a>
                </div>

                <div className="grid gap-3 md:grid-cols-[minmax(15rem,1.5fr)_1fr_1fr]">
                    <label className="grid gap-1.5 text-sm font-semibold text-slate-700">
                        Cari nama atau kode registrasi
                        <input
                            type="search"
                            value={searchInput}
                            onChange={(event) => {
                                setSearchInput(event.target.value);
                                setPage(1);
                            }}
                            placeholder="Contoh: Alya atau FTS-2026..."
                            className={fieldClass}
                        />
                    </label>

                    <label className="grid gap-1.5 text-sm font-semibold text-slate-700">
                        Jenjang
                        <select value={educationLevel} onChange={changeEducationLevel} className={fieldClass}>
                            <option value="">Semua jenjang</option>
                            {educationLevels.map((level) => (
                                <option key={level} value={level}>{level}</option>
                            ))}
                        </select>
                    </label>

                    <label className="grid gap-1.5 text-sm font-semibold text-slate-700">
                        Status
                        <select value={status} onChange={changeStatus} className={fieldClass}>
                            <option value="">Semua status</option>
                            {registrationStatuses.map((registrationStatus) => (
                                <option key={registrationStatus} value={registrationStatus}>
                                    {statusLabels[registrationStatus]}
                                </option>
                            ))}
                        </select>
                    </label>
                </div>
            </div>

            {listError && (
                <div role="alert" className="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-800">
                    {listError}
                </div>
            )}

            {isLoading && (
                <p role="status" className="rounded-xl bg-blue-50 px-4 py-3 text-sm font-medium text-blue-900">
                    Memuat data pendaftar...
                </p>
            )}

            {!isLoading && registrations.length === 0 && !listError && (
                <div className="grid justify-items-center gap-2 rounded-2xl border border-dashed border-slate-300 bg-white px-5 py-12 text-center">
                    <h3 className="font-bold text-[#122b53]">Belum ada data yang cocok</h3>
                    <p className="text-sm text-slate-600">Coba ubah kata pencarian atau filter yang dipilih.</p>
                </div>
            )}

            {registrations.length > 0 && (
                <>
                    <div className="grid gap-3 md:hidden">
                        {registrations.map((registration) => (
                            <RegistrationSummary
                                key={registration.id}
                                registration={registration}
                                onOpen={() => openRegistration(registration)}
                            />
                        ))}
                    </div>

                    <div className="hidden overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm md:block">
                        <div className="overflow-x-auto">
                            <table className="w-full min-w-[760px] divide-y divide-slate-200 text-left text-sm">
                                <thead className="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                                    <tr>
                                        <th scope="col" className="px-5 py-4 font-bold">Pendaftar</th>
                                        <th scope="col" className="px-5 py-4 font-bold">Jenjang</th>
                                        <th scope="col" className="px-5 py-4 font-bold">Tanggal masuk</th>
                                        <th scope="col" className="px-5 py-4 font-bold">Status</th>
                                        <th scope="col" className="px-5 py-4 text-right font-bold">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody className="divide-y divide-slate-100">
                                    {registrations.map((registration) => (
                                        <tr key={registration.id} className="transition hover:bg-slate-50">
                                            <td className="px-5 py-4">
                                                <div className="grid gap-1">
                                                    <span className="font-bold text-[#122b53]">{registration.student_name}</span>
                                                    <code className="text-xs text-slate-500">{registration.registration_code}</code>
                                                </div>
                                            </td>
                                            <td className="px-5 py-4 font-medium text-slate-700">{registration.education_level}</td>
                                            <td className="px-5 py-4 text-slate-600">{formatDate(registration.created_at)}</td>
                                            <td className="px-5 py-4"><StatusBadge status={registration.status} /></td>
                                            <td className="px-5 py-4 text-right">
                                                <button
                                                    type="button"
                                                    onClick={() => openRegistration(registration)}
                                                    className="rounded-lg px-3 py-2 font-bold text-[#0757df] transition hover:bg-blue-50"
                                                >
                                                    Lihat detail
                                                </button>
                                            </td>
                                        </tr>
                                    ))}
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <nav aria-label="Halaman data pendaftar" className="flex items-center justify-between gap-4 rounded-xl bg-white px-4 py-3 shadow-sm">
                        <button
                            type="button"
                            onClick={() => setPage((current) => Math.max(1, current - 1))}
                            disabled={pagination.current_page <= 1 || isLoading}
                            className="rounded-lg border border-slate-200 px-3 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 disabled:cursor-not-allowed disabled:opacity-50"
                        >
                            Sebelumnya
                        </button>
                        <span className="text-center text-xs font-medium text-slate-600 sm:text-sm">
                            Halaman {pagination.current_page || 1} dari {pagination.last_page || 1}
                        </span>
                        <button
                            type="button"
                            onClick={() => setPage((current) => Math.min(pagination.last_page || 1, current + 1))}
                            disabled={pagination.current_page >= pagination.last_page || isLoading}
                            className="rounded-lg border border-slate-200 px-3 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 disabled:cursor-not-allowed disabled:opacity-50"
                        >
                            Berikutnya
                        </button>
                    </nav>
                </>
            )}

            {isDetailOpen && (
                <div
                    className="fixed inset-0 z-50 grid place-items-center overflow-y-auto bg-slate-950/55 p-3 sm:p-6"
                    onMouseDown={(event) => {
                        if (event.target === event.currentTarget && !isUpdating) {
                            closeDetail();
                        }
                    }}
                >
                    <section
                        role="dialog"
                        aria-modal="true"
                        aria-labelledby="registration-detail-title"
                        className="my-auto grid max-h-[92vh] w-full max-w-3xl gap-5 overflow-y-auto rounded-2xl bg-white p-5 shadow-2xl sm:p-7"
                    >
                        <div className="flex items-start justify-between gap-4">
                            <div className="grid gap-1">
                                <p className="text-xs font-bold uppercase tracking-[0.14em] text-[#0757df]">Detail pendaftar</p>
                                <h2 id="registration-detail-title" className="text-xl font-extrabold text-[#122b53]">
                                    {activeRegistration?.student_name || 'Informasi pendaftaran'}
                                </h2>
                                {activeRegistration && (
                                    <code className="break-all text-xs text-slate-500">{activeRegistration.registration_code}</code>
                                )}
                            </div>
                            <button
                                type="button"
                                onClick={closeDetail}
                                disabled={isUpdating}
                                aria-label="Tutup detail"
                                className="grid size-10 shrink-0 place-items-center rounded-full border border-slate-200 text-xl text-slate-600 transition hover:bg-slate-100 disabled:opacity-50"
                            >
                                ×
                            </button>
                        </div>

                        {isDetailLoading && (
                            <p role="status" className="rounded-xl bg-blue-50 px-4 py-3 text-sm font-medium text-blue-900">
                                Memuat biodata pendaftar...
                            </p>
                        )}

                        {detailError && (
                            <div role="alert" className="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-800">
                                {detailError}
                            </div>
                        )}

                        {actionMessage && (
                            <p role="status" className="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
                                {actionMessage}
                            </p>
                        )}

                        {activeRegistration && (
                            <>
                                <div className="flex flex-wrap items-center gap-3">
                                    <StatusBadge status={activeRegistration.status} />
                                    <span className="text-sm text-slate-500">
                                        Diterima {formatDate(activeRegistration.created_at)}
                                    </span>
                                </div>

                                <dl className="grid gap-3 sm:grid-cols-2">
                                    <DetailField label="Jenjang pendidikan" value={activeRegistration.education_level} />
                                    <DetailField label="NIK / NISN" value={activeRegistration.student_identifier} />
                                    <DetailField label="Tempat lahir" value={activeRegistration.birth_place} />
                                    <DetailField label="Tanggal lahir" value={formatDate(activeRegistration.birth_date)} />
                                    <DetailField
                                        label="Jenis kelamin"
                                        value={activeRegistration.gender === 'female' ? 'Perempuan' : 'Laki-laki'}
                                    />
                                    <DetailField label="Asal sekolah / TK" value={activeRegistration.previous_school} />
                                    <DetailField label="Nama orang tua / wali" value={activeRegistration.parent_guardian_name} />
                                    <DetailField label="Nomor WhatsApp" value={activeRegistration.phone} />
                                    <DetailField label="Email orang tua / wali" value={activeRegistration.email} />
                                    <DetailField label="Alamat lengkap" value={activeRegistration.address} />
                                </dl>

                                <label className="grid gap-2 text-sm font-bold text-slate-700">
                                    Catatan admin
                                    <textarea
                                        value={adminNotes}
                                        onChange={(event) => setAdminNotes(event.target.value)}
                                        maxLength={5000}
                                        rows={3}
                                        placeholder="Tambahkan catatan pemeriksaan dokumen atau tindak lanjut..."
                                        className={fieldClass}
                                    />
                                    <span className="text-xs font-normal text-slate-500">
                                        {adminNotes.length.toLocaleString('id-ID')} / 5.000 karakter
                                    </span>
                                </label>

                                <div className="flex flex-col-reverse gap-3 border-t border-slate-100 pt-4 sm:flex-row sm:justify-end">
                                    <button
                                        type="button"
                                        onClick={() => updateRegistrationStatus('rejected')}
                                        disabled={isUpdating || activeRegistration.status === 'rejected'}
                                        className="min-h-11 rounded-xl border border-rose-200 px-5 py-2.5 text-sm font-bold text-rose-700 transition hover:bg-rose-50 disabled:cursor-not-allowed disabled:opacity-50"
                                    >
                                        {isUpdating ? 'Menyimpan...' : 'Tolak'}
                                    </button>
                                    <button
                                        type="button"
                                        onClick={() => updateRegistrationStatus('verified')}
                                        disabled={isUpdating || activeRegistration.status === 'verified'}
                                        className="min-h-11 rounded-xl bg-emerald-700 px-5 py-2.5 text-sm font-bold text-white transition hover:bg-emerald-800 disabled:cursor-not-allowed disabled:opacity-50"
                                    >
                                        {isUpdating ? 'Menyimpan...' : 'Verifikasi'}
                                    </button>
                                </div>
                            </>
                        )}
                    </section>
                </div>
            )}
        </section>
    );
}
