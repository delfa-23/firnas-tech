import { createRoot } from 'react-dom/client';
import AdminRegistrationManager from './components/AdminRegistrationManager.jsx';
import GalleryViewer from './components/GalleryViewer.jsx';
import RegistrationForm from './components/RegistrationForm.jsx';

const galleryElement = document.getElementById('gallery-viewer-root');

if (galleryElement) {
    createRoot(galleryElement).render(
        <GalleryViewer images={JSON.parse(galleryElement.dataset.images || '[]')} />,
    );
}

const registrationElement = document.getElementById('registration-form-root');

if (registrationElement) {
    createRoot(registrationElement).render(
        <RegistrationForm
            initialEducationLevel={registrationElement.dataset.initialLevel || ''}
            endpoint={registrationElement.dataset.endpoint}
        />,
    );
}

const adminRegistrationElement = document.getElementById('admin-registration-manager-root');

if (adminRegistrationElement) {
    createRoot(adminRegistrationElement).render(
        <AdminRegistrationManager
            listEndpoint={adminRegistrationElement.dataset.listEndpoint}
            detailTemplate={adminRegistrationElement.dataset.detailTemplate}
            updateTemplate={adminRegistrationElement.dataset.updateTemplate}
            exportEndpoint={adminRegistrationElement.dataset.exportEndpoint}
        />,
    );
}
