@extends('layouts.app')

@section('seo')
    <x-seo-meta
        title="Legalitas Produk — Barujari"
        description="Dokumen legalitas, sertifikasi halal, SNI, dan izin edar BPOM resmi Barujari."
        :canonicalUrl="url('/legalitas')"
    />
@endsection

@section('content')
<style>
    .legal-page {
        padding: 60px 0 100px;
        background-color: #ffffff;
        min-height: 80vh;
    }

    .legal-header {
        text-align: center;
        max-width: 600px;
        margin: 0 auto 48px;
    }

    .legal-header h1 {
        font-size: 32px;
        font-weight: 800;
        color: var(--dark);
        margin-bottom: 8px;
    }

    .legal-header p {
        font-size: 15px;
        color: var(--gray);
        line-height: 1.5;
    }

    .legal-list-container {
        max-width: 800px;
        margin: 0 auto;
        background: #ffffff;
        border: 1px solid #eef0f4;
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
        overflow: hidden;
    }

    .legal-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 20px 24px;
        border-bottom: 1px solid #f1f3f7;
        transition: background-color 0.15s ease;
        gap: 16px;
    }

    .legal-item:last-child {
        border-bottom: none;
    }

    .legal-item:hover {
        background-color: #faf9ff;
    }

    .legal-item-left {
        display: flex;
        align-items: center;
        gap: 16px;
        min-width: 0;
    }

    .pdf-icon-box {
        width: 42px;
        height: 42px;
        border-radius: 10px;
        background: #fee2e2;
        color: #ef4444;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .legal-item-info {
        min-width: 0;
    }

    .legal-item-title {
        font-size: 16px;
        font-weight: 700;
        color: var(--dark);
        margin-bottom: 3px;
    }

    .legal-item-sub {
        font-size: 13px;
        color: var(--gray);
    }

    .legal-item-actions {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-shrink: 0;
    }

    .btn-view {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 16px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        background: var(--primary-light);
        color: var(--primary);
        border: none;
        cursor: pointer;
        transition: all 0.15s ease;
        text-decoration: none;
    }

    .btn-view:hover {
        background: var(--primary);
        color: #ffffff;
    }

    .btn-download {
        width: 36px;
        height: 36px;
        border-radius: 8px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        color: var(--gray);
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.15s ease;
        text-decoration: none;
    }

    .btn-download:hover {
        background: #ffffff;
        color: var(--dark);
        border-color: var(--gray-light);
    }

    /* Minimal Modal */
    .pdf-modal {
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.6);
        backdrop-filter: blur(4px);
        z-index: 999;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }

    .pdf-modal-card {
        background: #ffffff;
        width: 100%;
        max-width: 960px;
        height: 88vh;
        border-radius: 16px;
        display: flex;
        flex-direction: column;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
        overflow: hidden;
    }

    .modal-bar {
        padding: 14px 20px;
        border-bottom: 1px solid #eef0f4;
        display: flex;
        align-items: center;
        justify-content: space-between;
        background: #ffffff;
    }

    .modal-bar-title {
        font-size: 15px;
        font-weight: 700;
        color: var(--dark);
    }

    .modal-bar-actions {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .btn-close-modal {
        width: 32px;
        height: 32px;
        border-radius: 6px;
        border: 1px solid #e2e8f0;
        background: #ffffff;
        color: var(--gray);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        cursor: pointer;
    }

    .btn-close-modal:hover {
        background: #fee2e2;
        color: #ef4444;
        border-color: #fca5a5;
    }

    .modal-frame {
        flex: 1;
        width: 100%;
        height: 100%;
        border: none;
        background: #525659;
    }

    @media (max-width: 600px) {
        .legal-item {
            flex-direction: column;
            align-items: flex-start;
            gap: 12px;
        }

        .legal-item-actions {
            width: 100%;
        }

        .btn-view {
            flex: 1;
            justify-content: center;
        }
    }
</style>

<div class="legal-page" x-data="{
    modalOpen: false,
    selectedDoc: null,
    documents: [
        {
            title: 'Sertifikat Halal Indonesia',
            issuer: 'BPJPH Kementerian Agama & MUI',
            filename: 'HALAL BRJ.pdf',
            url: '{{ asset('documents/legalitas/HALAL BRJ.pdf') }}'
        },
        {
            title: 'Standar Nasional Indonesia (SNI)',
            issuer: 'Air Mineral Alami — BSN',
            filename: 'SNI BARUJARI.pdf',
            url: '{{ asset('documents/legalitas/SNI BARUJARI.pdf') }}'
        },
        {
            title: 'Izin Edar BPOM — Botol PET',
            issuer: 'BPOM RI MD (330ml, 600ml, 1500ml)',
            filename: 'NIE BOTOL PET.pdf',
            url: '{{ asset('documents/legalitas/NIE BOTOL PET.pdf') }}'
        },
        {
            title: 'Izin Edar BPOM — Galon 19 Liter',
            issuer: 'BPOM RI MD',
            filename: 'NIE GALON.pdf',
            url: '{{ asset('documents/legalitas/NIE GALON.pdf') }}'
        },
        {
            title: 'Izin Edar BPOM — Gelas (Cup) PET',
            issuer: 'BPOM RI MD (200ml, 220ml)',
            filename: 'NIE GELAS PET.pdf',
            url: '{{ asset('documents/legalitas/NIE GELAS PET.pdf') }}'
        },
        {
            title: 'Quality Management System',
            issuer: 'Sistem Manajemen Mutu & Standar Produksi',
            filename: 'Quality management.pdf',
            url: '{{ asset('documents/legalitas/Quality management.pdf') }}'
        },
        {
            title: 'Laporan Hasil Uji (LHU) BBIA',
            issuer: 'Balai Besar Standardisasi dan Pelayanan Jasa Industri Agro',
            url: 'https://tte.bbia.go.id/listdoks.php?q=gXeano6WUHiW',
            isExternal: true
        }
    ],
    open(doc) {
        if (doc.isExternal) {
            window.open(doc.url, '_blank');
            return;
        }
        this.selectedDoc = doc;
        this.modalOpen = true;
        document.body.style.overflow = 'hidden';
    },
    close() {
        this.modalOpen = false;
        document.body.style.overflow = 'auto';
    }
}" @keydown.escape.window="close()">

    <div class="container">
        <!-- Header Ringkas & Bersih -->
        <div class="legal-header">
            <h1>Legalitas Produk</h1>
            <p>Dokumen sertifikasi dan izin edar resmi produk Barujari.</p>
        </div>

        <!-- 1 List Bersih & Langsung Ke Tujuan -->
        <div class="legal-list-container">
            <template x-for="doc in documents" :key="doc.title">
                <div class="legal-item">
                    <div class="legal-item-left">
                        <div class="pdf-icon-box" :style="doc.isExternal ? 'background: #eff6ff; color: #2563eb;' : ''">
                            <template x-if="doc.isExternal">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/>
                                    <path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/>
                                </svg>
                            </template>
                            <template x-if="!doc.isExternal">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/>
                                    <polyline points="14 2 14 8 20 8"/>
                                </svg>
                            </template>
                        </div>
                        <div class="legal-item-info">
                            <div class="legal-item-title" x-text="doc.title"></div>
                            <div class="legal-item-sub" x-text="doc.issuer"></div>
                        </div>
                    </div>

                    <div class="legal-item-actions">
                        <template x-if="doc.isExternal">
                            <a :href="doc.url" target="_blank" class="btn-view" style="background: #eff6ff; color: #2563eb;">
                                <span>Buka Dokumen</span>
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/>
                                    <polyline points="15 3 21 3 21 9"/>
                                    <line x1="10" x2="21" y1="14" y2="3"/>
                                </svg>
                            </a>
                        </template>

                        <template x-if="!doc.isExternal">
                            <div style="display: flex; gap: 8px;">
                                <button type="button" class="btn-view" @click="open(doc)">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/>
                                        <circle cx="12" cy="12" r="3"/>
                                    </svg>
                                    <span>Lihat PDF</span>
                                </button>
                                <a :href="doc.url" :download="doc.filename" class="btn-download" title="Unduh Dokumen">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                                        <polyline points="7 10 12 15 17 10"/>
                                        <line x1="12" x2="12" y1="15" y2="3"/>
                                    </svg>
                                </a>
                            </div>
                        </template>
                    </div>
                </div>
            </template>
        </div>
    </div>

    <!-- PDF Viewer Modal -->
    <div class="pdf-modal" x-show="modalOpen" x-transition.opacity style="display: none;" @click.self="close()">
        <div class="pdf-modal-card" x-show="modalOpen" x-transition>
            <div class="modal-bar">
                <span class="modal-bar-title" x-text="selectedDoc?.title"></span>
                <div class="modal-bar-actions">
                    <a :href="selectedDoc?.url" target="_blank" class="btn-view" style="padding: 6px 12px; font-size: 12px;">
                        Tab Baru ↗
                    </a>
                    <button type="button" class="btn-close-modal" @click="close()">✕</button>
                </div>
            </div>
            <div style="flex: 1; position: relative;">
                <template x-if="selectedDoc">
                    <iframe :src="selectedDoc.url + '#toolbar=1&navpanes=0'" class="modal-frame" title="PDF Preview"></iframe>
                </template>
            </div>
        </div>
    </div>

</div>
@endsection
