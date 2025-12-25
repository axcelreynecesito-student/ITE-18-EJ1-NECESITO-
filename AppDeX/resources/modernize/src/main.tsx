import { createRoot } from 'react-dom/client';
import React from 'react';
import App from './App.tsx';
import './index.css';

function mount() {
    let rootElement = document.getElementById('root');

    // Robust finding strategy
    if (!rootElement) {
        rootElement = document.querySelector('#root');
    }

    if (!rootElement) {
        // Fallback: Create root if missing
        console.warn('Root missing. Creating root-forced...');
        rootElement = document.createElement('div');
        rootElement.id = 'root-forced';
        document.body.appendChild(rootElement);
    }

    if (rootElement) {
        try {
            const root = createRoot(rootElement);
            root.render(<App />);
        } catch (err) {
            console.error('Render failed:', err);
            document.body.innerHTML += `<div style=\"color:red; padding:20px;\">App Crash: ${err}</div>`;
        }
    }
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', mount);
} else {
    mount();
}
