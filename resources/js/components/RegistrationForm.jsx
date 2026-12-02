import { useRef, useState } from 'react';

const educationLevels = ['Preschool', 'SD', 'SMP', 'SMA'];
const inputClass =
    'w-full rounded-xl border border-[#dce5f0] bg-white px-4 py-3 text-sm text-[#102d5c] outline-none transition placeholder:text-slate-400 focus:border-[#0757df] focus:ring-2 focus:ring-[#0757df]/15';

function FormField({ id, label, required = false, error, children }) {
    return (
        <div className="grid content-start gap-2">
            <label htmlFor={id} className="text-sm font-bold text-[#102d5c]">
                {label}
                {required && (
                    <span className="ml-1 text-red-600" aria-hidden="true">
                        *
                    </span>
                )}
            </label>
            {children}
            {error && (
                <p id={`${id}-error`} className="text-xs font-medium text-red-700">
                    {error}
                </p>
            )}
        </div>
    );
}

function educationLevelName(level) {
    return level === 'Preschool' ? 'Pre-School' : level;
}

export default function RegistrationForm({ initialEducationLevel = '', endpoint }) {
    const formRef = useRef(null);
    const safeInitialLevel = educationLevels.includes(initialEducationLevel)
        ? initialEducationLevel
        : '';
    const [formData, setFormData] = useState({
        education_level: safeInitialLevel,
        student_name: '',
        student_identifier: '',
        birth_place: '',
        birth_date: '',
        gender: '',
        previous_school: '',
        parent_guardian_name: '',
        phone: '',
        email: '',
        address: '',
    });
    const [errors, setErrors] = useState({});
    const [notice, setNotice] = useState('');
    const [mode, setMode] = useState('form');
    const [receipt, setReceipt] = useState(null);
    const [isSubmitting, setIsSubmitting] = useState(false);
    const [copyMessage, setCopyMessage] = useState('');
    const today = new Date(Date.now() - new Date().getTimezoneOffset() * 60000)
        .toISOString()
        .slice(0, 10);

    function errorFor(name) {
        const error = errors[name];

        return Array.isArray(error) ? error[0] : error || '';
    }

    function updateField(event) {
        const { name, value } = event.target;

        setFormData((current) => ({ ...current, [name]: value }));
        setErrors((current) => ({ ...current, [name]: undefined }));
        setNotice('');
    }

    function reviewRegistration(event) {
        event.preventDefault();

        if (!formRef.current?.reportValidity()) {
            return;
        }

        setErrors({});
        setNotice('');
        setMode('review');
    }

    async function submitRegistration() {
        if (isSubmitting) {
            return;
        }

        setIsSubmitting(true);
        setNotice('');

        try {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

            if (!csrfToken || !endpoint) {
                throw new Error('Token keamanan atau alamat pengiriman tidak tersedia. Muat ulang halaman.');
            }

            const response = await fetch(endpoint, {
                method: 'POST',
                headers: {
                    Accept: 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify(formData),
            });
            let payload;

            try {
                payload = await response.json();
            } catch {
                throw new Error('Server mengirim respons yang tidak dapat dibaca. Silakan coba kembali.');
            }

            if (!response.ok) {
                if (response.status === 422 && payload.errors) {
                    setErrors(payload.errors);
                    setNotice('Periksa kembali data yang ditandai sebelum mengirim formulir.');
                    setMode('form');

                    return;
                }

                setNotice(
                    typeof payload.message === 'string'
                        ? payload.message
                        : 'Pendaftaran belum berhasil dikirim. Silakan coba kembali.',
                );

                return;
            }

            if (!payload.registration?.registration_code) {
                throw new Error('Pendaftaran tersimpan, tetapi kode registrasi tidak diterima. Hubungi sekolah.');
            }

            setReceipt(payload.registration);
            setMode('receipt');
        } catch (error) {
            setNotice(
                error instanceof Error
                    ? error.message
                    : 'Terjadi kendala saat mengirim pendaftaran. Silakan coba kembali.',
            );
        } finally {
            setIsSubmitting(false);
        }
    }

    async function copyRegistrationCode() {
        try {
            await navigator.clipboard.writeText(receipt.registration_code);
            setCopyMessage('Kode registrasi berhasil disalin.');
        } catch {
            setCopyMessage('Clipboard tidak tersedia. Silakan salin kode secara manual.');
        }
    }

    const summaryRows = [
        ['Jenjang pendidikan', educationLevelName(formData.education_level)],
        ['Nama calon siswa', formData.student_name],
        ['NIK / NISN', formData.student_identifier || 'Tidak diisi'],
        ['Tempat, tanggal lahir', `${formData.birth_place}, ${formData.birth_date}`],
        ['Jenis kelamin', formData.gender === 'female' ? 'Perempuan' : 'Laki-laki'],
        ['Asal sekolah / TK', formData.previous_school || 'Tidak diisi'],
        ['Nama orang tua / wali', formData.parent_guardian_name],
        ['Nomor WhatsApp', formData.phone],
        ['Email', formData.email],
        ['Alamat lengkap', formData.address],
    ];

    if (mode === 'receipt' && receipt) {
        return (
            <section
                className="registration-receipt grid gap-6 rounded-[28px] bg-[#071e4b] p-6 text-white shadow-xl shadow-[#102d5c]/10 sm:p-10"
                aria-labelledby="registration-receipt-title"
                aria-live="polite"
            >
                <div className="grid gap-3">
                    <span className="text-[10px] font-extrabold tracking-[0.2em] text-lime-300">
                        PENDAFTARAN BERHASIL
                    </span>
                    <h2 id="registration-receipt-title" className="text-2xl font-bold sm:text-3xl">
                        Bukti pendaftaran siswa
                    </h2>
                    <p className="text-sm leading-7 text-blue-100/80">
                        Simpan kode ini untuk membantu tim sekolah menelusuri pendaftaran Anda.
                    </p>
                </div>

                <div className="grid gap-5 rounded-2xl bg-white p-5 text-[#102d5c] sm:grid-cols-2 sm:p-7">
                    <div className="grid gap-2 sm:col-span-2">
                        <span className="text-xs font-bold tracking-wide text-[#52637e]">
                            KODE REGISTRASI
                        </span>
                        <code className="break-all text-2xl font-extrabold tracking-wide sm:text-3xl">
                            {receipt.registration_code}
                        </code>
                    </div>
                    <div className="grid gap-1">
                        <span className="text-xs font-semibold text-[#52637e]">Nama siswa</span>
                        <span className="font-bold">{receipt.student_name}</span>
                    </div>
                    <div className="grid gap-1">
                        <span className="text-xs font-semibold text-[#52637e]">Jenjang</span>
                        <span className="font-bold">
                            {educationLevelName(receipt.education_level)}
                        </span>
                    </div>
                    <div className="grid gap-1 sm:col-span-2">
                        <span className="text-xs font-semibold text-[#52637e]">Status</span>
                        <span className="inline-flex w-fit items-center gap-2 rounded-full bg-[#fff4d6] px-3 py-1.5 text-sm font-bold text-[#795b12]">
                            <span className="size-2 rounded-full bg-[#e5a914]" aria-hidden="true" />
                            Menunggu Verifikasi
                        </span>
                    </div>
                </div>

                <div className="grid justify-items-start gap-3 sm:flex sm:items-center">
                    <button
                        type="button"
                        onClick={copyRegistrationCode}
                        className="inline-flex min-h-11 items-center justify-center rounded-full bg-[#9be52a] px-5 py-3 text-sm font-extrabold text-[#102d5c] transition hover:bg-[#b2f457] print:hidden"
                    >
                        Salin kode registrasi
                    </button>
                    <button
                        type="button"
                        onClick={() => window.print()}
                        className="inline-flex min-h-11 items-center justify-center rounded-full border border-white/30 px-5 py-3 text-sm font-bold text-white transition hover:bg-white/10 print:hidden"
                    >
                        Cetak bukti
                    </button>
                    {copyMessage && (
                        <span className="text-sm text-blue-100" role="status">
                            {copyMessage}
                        </span>
                    )}
                </div>
            </section>
        );
    }

    return (
        <form
            ref={formRef}
            onSubmit={reviewRegistration}
            className="grid gap-6"
        >
            {notice && (
                <div
                    role="alert"
                    className="rounded-2xl border border-[#f2c5c5] bg-[#fff5f5] px-5 py-4 text-sm font-medium leading-6 text-red-800"
                >
                    {notice}
                </div>
            )}

            {mode === 'form' && (
                <>
                    <fieldset className="grid gap-5 rounded-[26px] border border-[#e1e9f2] bg-white p-5 sm:p-7">
                        <legend className="px-2 text-lg font-bold text-[#102d5c]">
                            Data calon siswa
                        </legend>
                        <div className="grid gap-5 sm:grid-cols-2">
                            <FormField
                                id="education_level"
                                label="Jenjang pendidikan"
                                required
                                error={errorFor('education_level')}
                            >
                                <select
                                    id="education_level"
                                    name="education_level"
                                    value={formData.education_level}
                                    onChange={updateField}
                                    required
                                    aria-invalid={Boolean(errorFor('education_level'))}
                                    aria-describedby={
                                        errorFor('education_level') ? 'education_level-error' : undefined
                                    }
                                    className={inputClass}
                                >
                                    <option value="">Pilih jenjang</option>
                                    {educationLevels.map((level) => (
                                        <option key={level} value={level}>
                                            {educationLevelName(level)}
                                        </option>
                                    ))}
                                </select>
                            </FormField>

                            <FormField
                                id="student_name"
                                label="Nama lengkap"
                                required
                                error={errorFor('student_name')}
                            >
                                <input
                                    id="student_name"
                                    name="student_name"
                                    type="text"
                                    value={formData.student_name}
                                    onChange={updateField}
                                    autoComplete="name"
                                    maxLength={255}
                                    required
                                    aria-invalid={Boolean(errorFor('student_name'))}
                                    aria-describedby={
                                        errorFor('student_name') ? 'student_name-error' : undefined
                                    }
                                    className={inputClass}
                                />
                            </FormField>

                            <FormField
                                id="student_identifier"
                                label="NIK / NISN (opsional)"
                                error={errorFor('student_identifier')}
                            >
                                <input
                                    id="student_identifier"
                                    name="student_identifier"
                                    type="text"
                                    inputMode="numeric"
                                    pattern="(?:[0-9]{10}|[0-9]{16})"
                                    title="Masukkan NISN 10 angka atau NIK 16 angka."
                                    value={formData.student_identifier}
                                    onChange={updateField}
                                    maxLength={16}
                                    aria-invalid={Boolean(errorFor('student_identifier'))}
                                    aria-describedby={
                                        errorFor('student_identifier')
                                            ? 'student_identifier-error'
                                            : undefined
                                    }
                                    className={inputClass}
                                />
                            </FormField>

                            <FormField
                                id="birth_place"
                                label="Tempat lahir"
                                required
                                error={errorFor('birth_place')}
                            >
                                <input
                                    id="birth_place"
                                    name="birth_place"
                                    type="text"
                                    value={formData.birth_place}
                                    onChange={updateField}
                                    autoComplete="address-level2"
                                    maxLength={255}
                                    required
                                    aria-invalid={Boolean(errorFor('birth_place'))}
                                    aria-describedby={
                                        errorFor('birth_place') ? 'birth_place-error' : undefined
                                    }
                                    className={inputClass}
                                />
                            </FormField>

                            <FormField
                                id="birth_date"
                                label="Tanggal lahir"
                                required
                                error={errorFor('birth_date')}
                            >
                                <input
                                    id="birth_date"
                                    name="birth_date"
                                    type="date"
                                    value={formData.birth_date}
                                    onChange={updateField}
                                    max={today}
                                    required
                                    aria-invalid={Boolean(errorFor('birth_date'))}
                                    aria-describedby={
                                        errorFor('birth_date') ? 'birth_date-error' : undefined
                                    }
                                    className={inputClass}
                                />
                            </FormField>

                            <FormField
                                id="gender"
                                label="Jenis kelamin"
                                required
                                error={errorFor('gender')}
                            >
                                <select
                                    id="gender"
                                    name="gender"
                                    value={formData.gender}
                                    onChange={updateField}
                                    required
                                    aria-invalid={Boolean(errorFor('gender'))}
                                    aria-describedby={errorFor('gender') ? 'gender-error' : undefined}
                                    className={inputClass}
                                >
                                    <option value="">Pilih jenis kelamin</option>
                                    <option value="male">Laki-laki</option>
                                    <option value="female">Perempuan</option>
                                </select>
                            </FormField>

                            <FormField
                                id="previous_school"
                                label="Asal sekolah / TK sebelumnya (opsional)"
                                error={errorFor('previous_school')}
                            >
                                <input
                                    id="previous_school"
                                    name="previous_school"
                                    type="text"
                                    value={formData.previous_school}
                                    onChange={updateField}
                                    maxLength={255}
                                    aria-invalid={Boolean(errorFor('previous_school'))}
                                    aria-describedby={
                                        errorFor('previous_school') ? 'previous_school-error' : undefined
                                    }
                                    className={inputClass}
                                />
                            </FormField>
                        </div>
                    </fieldset>

                    <fieldset className="grid gap-5 rounded-[26px] border border-[#e1e9f2] bg-white p-5 sm:p-7">
                        <legend className="px-2 text-lg font-bold text-[#102d5c]">
                            Data orang tua / wali
                        </legend>
                        <div className="grid gap-5 sm:grid-cols-2">
                            <FormField
                                id="parent_guardian_name"
                                label="Nama Ayah/Ibu/Wali"
                                required
                                error={errorFor('parent_guardian_name')}
                            >
                                <input
                                    id="parent_guardian_name"
                                    name="parent_guardian_name"
                                    type="text"
                                    value={formData.parent_guardian_name}
                                    onChange={updateField}
                                    autoComplete="name"
                                    maxLength={255}
                                    required
                                    aria-invalid={Boolean(errorFor('parent_guardian_name'))}
                                    aria-describedby={
                                        errorFor('parent_guardian_name')
                                            ? 'parent_guardian_name-error'
                                            : undefined
                                    }
                                    className={inputClass}
                                />
                            </FormField>

                            <FormField
                                id="phone"
                                label="Nomor WhatsApp aktif"
                                required
                                error={errorFor('phone')}
                            >
                                <input
                                    id="phone"
                                    name="phone"
                                    type="tel"
                                    value={formData.phone}
                                    onChange={updateField}
                                    autoComplete="tel"
                                    maxLength={30}
                                    required
                                    aria-invalid={Boolean(errorFor('phone'))}
                                    aria-describedby={errorFor('phone') ? 'phone-error' : undefined}
                                    className={inputClass}
                                />
                            </FormField>

                            <FormField
                                id="email"
                                label="Email orang tua / wali"
                                required
                                error={errorFor('email')}
                            >
                                <input
                                    id="email"
                                    name="email"
                                    type="email"
                                    value={formData.email}
                                    onChange={updateField}
                                    autoComplete="email"
                                    maxLength={255}
                                    required
                                    aria-invalid={Boolean(errorFor('email'))}
                                    aria-describedby={errorFor('email') ? 'email-error' : undefined}
                                    className={inputClass}
                                />
                            </FormField>

                            <FormField
                                id="address"
                                label="Alamat lengkap"
                                required
                                error={errorFor('address')}
                            >
                                <textarea
                                    id="address"
                                    name="address"
                                    value={formData.address}
                                    onChange={updateField}
                                    autoComplete="street-address"
                                    rows={3}
                                    maxLength={5000}
                                    required
                                    aria-invalid={Boolean(errorFor('address'))}
                                    aria-describedby={errorFor('address') ? 'address-error' : undefined}
                                    className={inputClass}
                                />
                            </FormField>
                        </div>
                    </fieldset>

                    <p className="text-xs leading-6 text-[#52637e]">
                        Data bertanda * wajib diisi. Data pendaftaran hanya digunakan untuk proses
                        penerimaan siswa baru.
                    </p>

                    <button
                        type="submit"
                        className="inline-flex min-h-12 w-fit items-center justify-center rounded-full bg-[#0757df] px-6 py-3 text-sm font-extrabold text-white transition hover:bg-[#0648bb]"
                    >
                        Tinjau data pendaftaran
                    </button>
                </>
            )}

            {mode === 'review' && (
                <section
                    className="grid gap-6 rounded-[26px] border border-[#e1e9f2] bg-white p-5 sm:p-8"
                    aria-labelledby="registration-review-title"
                >
                    <div className="grid gap-2">
                        <span className="text-[10px] font-extrabold tracking-[0.18em] text-[#0757df]">
                            LANGKAH TERAKHIR
                        </span>
                        <h2
                            id="registration-review-title"
                            className="text-2xl font-bold text-[#102d5c]"
                        >
                            Tinjau data pendaftaran
                        </h2>
                        <p className="text-sm leading-6 text-[#52637e]">
                            Pastikan data sudah benar sebelum dikirim ke sekolah.
                        </p>
                    </div>

                    <dl className="grid gap-4 sm:grid-cols-2">
                        {summaryRows.map(([label, value]) => (
                            <div
                                key={label}
                                className="grid content-start gap-1 border-b border-[#e8eef5] pb-3"
                            >
                                <dt className="text-xs font-semibold text-[#70809a]">{label}</dt>
                                <dd className="break-words text-sm font-semibold text-[#102d5c]">
                                    {value}
                                </dd>
                            </div>
                        ))}
                    </dl>

                    <div className="flex flex-wrap gap-3">
                        <button
                            type="button"
                            onClick={() => setMode('form')}
                            disabled={isSubmitting}
                            className="inline-flex min-h-12 items-center justify-center rounded-full border border-[#dce5f0] px-6 py-3 text-sm font-bold text-[#102d5c] transition hover:border-[#0757df] disabled:cursor-not-allowed disabled:opacity-60"
                        >
                            Kembali dan perbaiki
                        </button>
                        <button
                            type="button"
                            onClick={submitRegistration}
                            disabled={isSubmitting}
                            className="inline-flex min-h-12 items-center justify-center gap-2 rounded-full bg-[#0757df] px-6 py-3 text-sm font-extrabold text-white transition hover:bg-[#0648bb] disabled:cursor-wait disabled:opacity-70"
                        >
                            {isSubmitting ? (
                                <>
                                    <span
                                        className="size-4 animate-spin rounded-full border-2 border-white/40 border-t-white"
                                        aria-hidden="true"
                                    />
                                    Mengirim pendaftaran...
                                </>
                            ) : (
                                'Kirim pendaftaran'
                            )}
                        </button>
                    </div>
                </section>
            )}
        </form>
    );
}
