import Alpine from 'alpinejs';
import { initializeChatEncryption } from './chat-encryption.js';

window.Alpine = Alpine;

// Modul enkripsi chat agar dapat digunakan halaman pembeli dan penjual.
window.TrustChatEncryption = {
    initializeChatEncryption,
};

Alpine.start();