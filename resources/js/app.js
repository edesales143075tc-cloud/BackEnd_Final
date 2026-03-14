import './bootstrap';
import React from 'react';
import { createRoot } from 'react-dom/client';
import App from './app'; // Siguraduha nga sakto ang path sa imong App.js

const container = document.getElementById('app');
if (container) {
    const root = createRoot(container);
    root.render(<App />);
}