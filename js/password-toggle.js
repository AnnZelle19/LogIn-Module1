document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.password-toggle').forEach(function (wrapper) {
        const input = wrapper.querySelector('input');
        const button = wrapper.querySelector('.toggle-password');

        if (!input || !button) {
            return;
        }

        button.addEventListener('click', function (event) {
            event.preventDefault();
            const isPassword = input.type === 'password';
            input.type = isPassword ? 'text' : 'password';
            button.setAttribute('aria-label', isPassword ? 'Hide password' : 'Show password');
            button.innerHTML = isPassword ? 
                '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" viewBox="0 0 16 16"><path d="M10.79 12.912A7.48 7.48 0 0 1 8 13c-4.5 0-7-5-7-5a12.2 12.2 0 0 1 3.17-3.67L1.6 1.6a1 1 0 1 1 1.4-1.4l12.8 12.8a1 1 0 0 1-1.4 1.4l-2.01-2.01zM6.6 6.6A3 3 0 0 1 8 5c1.66 0 3 1.34 3 3 0 .64-.2 1.24-.54 1.74l-1.14-1.14A1.5 1.5 0 0 0 8 7.5c-.26 0-.5.07-.71.19L-1.14-1.14A2.98 2.98 0 0 1 6.6 6.6zM8 3c4.5 0 7 5 7 5a12.2 12.2 0 0 1-1.95 2.53l-1.36-1.36A10.06 10.06 0 0 0 13.8 8c-.4-.7-1.1-1.7-2.1-2.6L8 3z"/></svg>' :
                '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" viewBox="0 0 16 16"><path d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8zM8 12A4 4 0 1 0 8 4a4 4 0 0 0 0 8zm0-1.5a2.5 2.5 0 1 1 0-5 2.5 2.5 0 0 1 0 5z"/></svg>';
        });
    });
});
