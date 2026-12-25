@extends('layouts.pelanggan')

@section('title', 'Pesan Jasa Jahit - JAITIN')
@section('page-title', 'Pesan Jasa Jahit')
@section('page-description', 'Buat pesanan jahit sesuai kebutuhan dan model pakaian yang Anda inginkan.')

@section('styles')
<style>
    .pesanan-page {
        --pink: #b8898d;
        --pink-dark: #96696e;
        --pink-deep: #80575d;
        --pink-soft: #f5e5e3;
        --pink-pale: #fcf3f0;
        --cream: #fffaf7;
        --ink: #493936;
        --muted: #927f7b;
        --border: #eadbd2;
        --white: #fff;

        width: 100%;
        max-width: 1450px;
        margin: 0 auto;
        padding: 0 0 42px;
        color: var(--ink);
        font-family: inherit;
    }

    .pesanan-page *,
    .pesanan-page *::before,
    .pesanan-page *::after {
        box-sizing: border-box;
    }

    .pesanan-page .material-symbols-rounded {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-family: 'Material Symbols Rounded';
        font-weight: normal;
        font-style: normal;
        line-height: 1;
        letter-spacing: normal;
        text-transform: none;
        white-space: nowrap;
        direction: ltr;
        -webkit-font-feature-settings: 'liga';
        -webkit-font-smoothing: antialiased;
        font-variation-settings: 'FILL' 0, 'wght' 450, 'GRAD' 0, 'opsz' 24;
    }

    /* HERO */

    .pesanan-hero {
        position: relative;
        isolation: isolate;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 30px;
        min-height: 250px;
        margin-bottom: 28px;
        padding: clamp(30px, 4.5vw, 54px);
        overflow: hidden;
        border: 1px solid rgba(255,255,255,.16);
        border-radius: 27px;
        background:
            radial-gradient(ellipse at 85% 12%, rgba(255,255,255,.18), transparent 30%),
            radial-gradient(ellipse at 15% 100%, rgba(70,35,45,.17), transparent 42%),
            linear-gradient(118deg, #765057 0%, #96676e 43%, #bd898d 100%);
        box-shadow: 0 18px 42px rgba(105,65,72,.17);
        animation: pesananEnter .65s ease both;
    }

    .pesanan-hero::before,
    .pesanan-hero::after {
        content: "";
        position: absolute;
        z-index: -1;
        border: 1px solid rgba(255,255,255,.16);
        border-radius: 50%;
        pointer-events: none;
    }

    .pesanan-hero::before {
        width: 370px;
        height: 370px;
        top: -225px;
        right: 12%;
        background: rgba(255,255,255,.045);
        box-shadow: 0 0 0 30px rgba(255,255,255,.025),
                    0 0 0 65px rgba(255,255,255,.018);
    }

    .pesanan-hero::after {
        width: 270px;
        height: 270px;
        right: -95px;
        bottom: -185px;
        background: rgba(255,255,255,.07);
    }

    .pesanan-hero-content {
        position: relative;
        z-index: 1;
        max-width: 760px;
    }

    .pesanan-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        margin-bottom: 17px;
        color: rgba(255,255,255,.88);
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .19em;
        text-transform: uppercase;
    }

    .pesanan-eyebrow .material-symbols-rounded {
        font-size: 19px;
    }

    .pesanan-title {
        margin: 0 0 13px;
        color: #fffaf5;
        font-family: 'Playfair Display', Georgia, serif;
        font-size: clamp(30px, 4.2vw, 46px);
        font-weight: 700;
        line-height: 1.2;
        letter-spacing: -.04em;
    }

    .pesanan-subtitle {
        max-width: 620px;
        margin: 0;
        color: rgba(255,250,245,.86);
        font-size: 13px;
        line-height: 1.95;
    }

    .pesanan-hero-icon {
        position: relative;
        z-index: 1;
        display: flex;
        flex: 0 0 116px;
        align-items: center;
        justify-content: center;
        width: 116px;
        height: 116px;
        border: 1px solid rgba(255,255,255,.29);
        border-radius: 34px;
        background: rgba(255,255,255,.12);
        color: #fff;
        box-shadow: 0 15px 35px rgba(65,35,42,.12);
        backdrop-filter: blur(12px);
    }

    .pesanan-hero-icon .material-symbols-rounded {
        font-size: 57px;
        font-variation-settings: 'FILL' 1, 'wght' 350, 'GRAD' 0, 'opsz' 48;
    }

    /* MAIN CARD */

    .pesanan-card {
        position: relative;
        padding: clamp(23px, 3.5vw, 43px);
        border: 1px solid rgba(234,219,210,.95);
        border-radius: 25px;
        background: linear-gradient(145deg, rgba(255,255,255,.98), rgba(255,250,247,.98));
        box-shadow: 0 12px 35px rgba(104,63,76,.055),
                    0 2px 7px rgba(104,63,76,.025);
        animation: pesananEnter .7s .08s ease both;
    }

    @keyframes pesananEnter {
        from { opacity: 0; transform: translateY(15px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .pesanan-section + .pesanan-section {
        margin-top: 45px;
        padding-top: 39px;
        border-top: 1px solid #eee3de;
    }

    /* SECTION HEADING */

    .section-heading {
        display: flex;
        align-items: flex-start;
        gap: 16px;
        margin-bottom: 29px;
    }

    .section-number {
        display: flex;
        flex: 0 0 49px;
        align-items: center;
        justify-content: center;
        width: 49px;
        height: 49px;
        border: 1px solid #e9d1ce;
        border-radius: 16px;
        background: linear-gradient(145deg, #fbefec, #f1deda);
        color: var(--pink-dark);
        font-family: 'Playfair Display', Georgia, serif;
        font-size: 19px;
        font-weight: 700;
        box-shadow: 0 5px 14px rgba(150,105,110,.08);
    }

    .section-title {
        margin: 1px 0 6px;
        color: var(--ink);
        font-family: 'Playfair Display', Georgia, serif;
        font-size: 22px;
        font-weight: 700;
        line-height: 1.4;
        letter-spacing: -.02em;
    }

    .section-description {
        margin: 0;
        color: var(--muted);
        font-size: 12.5px;
        line-height: 1.8;
    }

    /* FORM */

    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 24px 26px;
    }

    .form-group {
        min-width: 0;
    }

    .form-group.full {
        grid-column: 1 / -1;
    }

    .pesanan-page .form-label {
        display: flex;
        align-items: center;
        gap: 5px;
        margin-bottom: 10px;
        color: #59433f;
        font-size: 12.5px;
        font-weight: 750;
    }

    .required {
        color: #bd6875;
    }

    .pesanan-page .form-control,
    .pesanan-page .form-select,
    .pesanan-page textarea {
        display: block;
        width: 100%;
        min-height: 51px;
        padding: 13px 16px;
        border: 1px solid #e7d9d1;
        border-radius: 13px;
        outline: none;
        background: #fff;
        color: var(--ink);
        font-family: inherit;
        font-size: 13px;
        line-height: 1.7;
        box-shadow: 0 2px 5px rgba(80,50,50,.018);
        transition: border-color .22s ease, box-shadow .22s ease, background .22s ease;
    }

    .pesanan-page .form-control:hover,
    .pesanan-page .form-select:hover,
    .pesanan-page textarea:hover {
        border-color: #cda9a2;
    }

    .pesanan-page .form-control:focus,
    .pesanan-page .form-select:focus,
    .pesanan-page textarea:focus {
        border-color: var(--pink);
        background: #fff;
        box-shadow: 0 0 0 4px rgba(184,137,141,.13);
    }

    .pesanan-page textarea {
        min-height: 120px;
        resize: vertical;
    }

    .pesanan-page .form-control::placeholder,
    .pesanan-page textarea::placeholder {
        color: #b4a19a;
        opacity: 1;
    }

    .pesanan-page .form-select {
        cursor: pointer;
    }

    .form-help {
        display: block;
        margin-top: 8px;
        color: #998780;
        font-size: 11px;
        line-height: 1.75;
    }

    /* DETAIL UKURAN */

    .ukuran-wrapper {
        padding: 22px;
        border: 1px solid #eadbd2;
        border-radius: 16px;
        background: linear-gradient(145deg, #fffaf7, #fff5f1);
    }

    .ukuran-heading {
        display: flex;
        align-items: center;
        gap: 9px;
        margin-bottom: 8px;
        color: #59433f;
        font-size: 13px;
        font-weight: 800;
    }

    .ukuran-heading .material-symbols-rounded {
        color: var(--pink-dark);
        font-size: 21px;
    }

    .ukuran-description {
        margin: 0 0 20px;
        color: #998780;
        font-size: 11.5px;
        line-height: 1.8;
    }

    .ukuran-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 19px 22px;
    }

    .ukuran-input-group {
        min-width: 0;
    }

    .ukuran-input-group label {
        display: block;
        margin-bottom: 8px;
        color: #59433f;
        font-size: 12px;
        font-weight: 750;
    }

    .ukuran-input-wrap {
        position: relative;
    }

    .ukuran-input-wrap input {
        display: block;
        width: 100%;
        min-height: 48px;
        padding: 12px 48px 12px 14px;
        border: 1px solid #e7d9d1;
        border-radius: 12px;
        outline: none;
        background: #fff;
        color: var(--ink);
        font-family: inherit;
        font-size: 13px;
        transition: border-color .2s ease, box-shadow .2s ease;
    }

    .ukuran-input-wrap input:hover {
        border-color: #cda9a2;
    }

    .ukuran-input-wrap input:focus {
        border-color: var(--pink);
        box-shadow: 0 0 0 4px rgba(184,137,141,.13);
    }

    .ukuran-input-wrap input::placeholder {
        color: #b4a19a;
    }

    .ukuran-satuan {
        position: absolute;
        top: 50%;
        right: 14px;
        transform: translateY(-50%);
        color: #a18b84;
        font-size: 11px;
        font-weight: 700;
        pointer-events: none;
    }

    /* ERROR */

    .error-box {
        display: flex;
        align-items: flex-start;
        gap: 13px;
        margin-bottom: 29px;
        padding: 18px 20px;
        border: 1px solid #efc4c8;
        border-radius: 15px;
        background: linear-gradient(120deg, #fff5f3, #fff0ef);
        color: #984c55;
        font-size: 12.5px;
        animation: pesananEnter .35s ease both;
    }

    .error-box > .material-symbols-rounded {
        flex: 0 0 auto;
        font-size: 24px;
    }

    .error-box strong {
        display: block;
        margin-bottom: 7px;
        font-size: 13px;
    }

    .error-box ul {
        margin: 0;
        padding-left: 18px;
        line-height: 1.9;
    }

    /* REFERENCE INTRO */

    .referensi-info {
        display: flex;
        align-items: flex-start;
        gap: 11px;
        margin: -5px 0 25px;
        padding: 15px 17px;
        border: 1px solid #eddfd9;
        border-radius: 13px;
        background: linear-gradient(120deg, #fff8f4, #fcf1ed);
        color: #806c65;
        font-size: 12px;
        line-height: 1.85;
    }

    .referensi-info .material-symbols-rounded {
        flex: 0 0 auto;
        margin-top: 1px;
        color: var(--pink-dark);
        font-size: 21px;
    }

    .referensi-subcategory-title,
    .referensi-gallery-title {
        display: flex;
        align-items: center;
        gap: 10px;
        margin: 29px 0 16px;
        color: #59433f;
        font-size: 13px;
        font-weight: 800;
    }

    .referensi-subcategory-title::before,
    .referensi-gallery-title::before {
        content: "";
        width: 4px;
        height: 19px;
        border-radius: 5px;
        background: linear-gradient(180deg, #c99799, #96696e);
    }

    /* CATEGORY CARDS */

    .referensi-category-menu {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 17px;
        margin: 19px 0 30px;
    }

    .referensi-category-btn {
        position: relative;
        isolation: isolate;
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        width: 100%;
        min-height: 215px;
        padding: 23px;
        overflow: hidden;
        border: 1px solid #eee0dc;
        border-radius: 19px;
        background: linear-gradient(145deg, #fff 0%, #fff8f5 100%);
        color: var(--ink);
        text-align: left;
        cursor: pointer;
        box-shadow: 0 5px 16px rgba(90,60,60,.035);
        transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease, background .25s ease;
    }

    .referensi-category-btn::before {
        content: "";
        position: absolute;
        z-index: -1;
        width: 165px;
        height: 165px;
        top: -76px;
        right: -57px;
        border-radius: 50%;
        background: rgba(184,137,141,.085);
        transition: transform .35s ease;
    }

    .referensi-category-btn:hover {
        transform: translateY(-4px);
        border-color: #c99b9e;
        box-shadow: 0 14px 28px rgba(120,75,75,.10);
    }

    .referensi-category-btn:hover::before {
        transform: scale(1.2);
    }

    .referensi-category-btn.active {
        border: 2px solid var(--pink);
        padding: 22px;
        background: linear-gradient(145deg, #fff7f3, #f9e9e6);
        box-shadow: 0 9px 25px rgba(184,137,141,.15);
    }

    .category-icon {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 59px;
        height: 59px;
        margin-bottom: 17px;
        border: 1px solid #efdcd7;
        border-radius: 18px;
        background: #f7eae6;
        color: var(--pink-dark);
        box-shadow: 0 5px 12px rgba(120,75,75,.055);
        transition: transform .25s ease, background .25s ease;
    }

    .category-icon .material-symbols-rounded {
        font-size: 31px;
    }

    .referensi-category-btn:hover .category-icon {
        transform: scale(1.08) rotate(-4deg);
    }

    .referensi-category-btn.active .category-icon {
        background: #ead0cc;
        color: #80575d;
    }

    .category-card-content {
        position: relative;
        z-index: 1;
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        width: 100%;
        gap: 6px;
    }

    .category-card-content strong {
        color: #563f40;
        font-size: 15px;
        font-weight: 800;
        line-height: 1.45;
    }

    .category-card-content small {
        min-height: 38px;
        color: #927e7d;
        font-size: 11.5px;
        line-height: 1.75;
    }

    .category-total {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        margin-top: 9px;
        padding: 7px 11px;
        border: 1px solid #ead8d3;
        border-radius: 30px;
        background: #f7e9e6;
        color: #a16f73;
        font-size: 10.5px;
        font-weight: 750;
    }

    .category-total .material-symbols-rounded {
        font-size: 15px;
    }

    .referensi-category-btn.active .category-total {
        border-color: var(--pink-dark);
        background: var(--pink-dark);
        color: #fff;
    }

    .category-arrow {
        position: absolute;
        z-index: 2;
        right: 17px;
        bottom: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: #f7e9e6;
        color: #a7797d;
        transition: all .25s ease;
    }

    .category-arrow .material-symbols-rounded {
        font-size: 19px;
    }

    .referensi-category-btn:hover .category-arrow,
    .referensi-category-btn.active .category-arrow {
        background: var(--pink-dark);
        color: #fff;
    }

    .referensi-category-btn:hover .category-arrow {
        transform: translateX(3px);
    }

    /* SUBCATEGORY */

    .referensi-subcategory-menu {
        display: flex;
        flex-wrap: wrap;
        gap: 9px;
        margin: 15px 0 21px;
    }

    .referensi-subcategory-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        min-height: 39px;
        padding: 10px 16px;
        border: 1px solid #eadbd7;
        border-radius: 30px;
        background: #fff;
        color: #745d5d;
        font-family: inherit;
        font-size: 11.5px;
        font-weight: 700;
        cursor: pointer;
        transition: all .2s ease;
    }

    .referensi-subcategory-btn::before {
        content: "";
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: #c9aaa5;
    }

    .referensi-subcategory-btn:hover {
        border-color: var(--pink);
        background: #fff4f1;
        color: var(--pink-dark);
    }

    .referensi-subcategory-btn.active {
        border-color: var(--pink-dark);
        background: var(--pink-dark);
        color: #fff;
        box-shadow: 0 4px 12px rgba(150,105,110,.19);
    }

    .referensi-subcategory-btn.active::before {
        background: #fff;
    }

    .referensi-category-description {
        margin: -5px 0 18px;
        color: #998780;
        font-size: 11.5px;
        line-height: 1.7;
    }

    .referensi-hidden {
        display: none !important;
    }

    /* REFERENCE GALLERY */

    .referensi-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 19px;
        margin-top: 16px;
    }

    .referensi-option {
        min-width: 0;
        animation: referenceFade .3s ease both;
    }

    @keyframes referenceFade {
        from { opacity: 0; transform: translateY(8px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .referensi-radio {
        position: absolute;
        width: 1px;
        height: 1px;
        opacity: 0;
        pointer-events: none;
    }

    .referensi-card {
        display: flex;
        height: 100%;
        flex-direction: column;
        overflow: hidden;
        border: 2px solid #eee0d9;
        border-radius: 18px;
        background: #fff;
        cursor: pointer;
        box-shadow: 0 4px 13px rgba(90,60,60,.025);
        transition: transform .24s ease, border-color .24s ease, box-shadow .24s ease;
    }

    .referensi-card:hover {
        transform: translateY(-4px);
        border-color: #d3aaa5;
        box-shadow: 0 12px 27px rgba(104,63,76,.11);
    }

    .referensi-radio:focus-visible + .referensi-card {
        outline: 3px solid rgba(184,137,141,.4);
        outline-offset: 3px;
    }

    .referensi-radio:checked + .referensi-card {
        border-color: var(--pink);
        box-shadow: 0 0 0 3px rgba(184,137,141,.14);
    }

    .referensi-image-wrap {
        position: relative;
        overflow: hidden;
        background: #f6eae4;
    }

    .referensi-image {
        display: block;
        width: 100%;
        height: 230px;
        object-fit: cover;
        transition: transform .4s ease;
    }

    .referensi-card:hover .referensi-image {
        transform: scale(1.045);
    }

    .referensi-check {
        position: absolute;
        top: 12px;
        right: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 35px;
        height: 35px;
        border: 2px solid rgba(255,255,255,.9);
        border-radius: 50%;
        background: rgba(255,255,255,.95);
        color: transparent;
        box-shadow: 0 3px 10px rgba(55,30,38,.13);
        transition: all .2s ease;
    }

    .referensi-check .material-symbols-rounded {
        font-size: 20px;
    }

    .referensi-radio:checked + .referensi-card .referensi-check {
        border-color: var(--pink-dark);
        background: var(--pink-dark);
        color: #fff;
    }

    .referensi-content {
        display: flex;
        flex: 1;
        flex-direction: column;
        padding: 17px;
    }

    .referensi-name {
        margin-bottom: 7px;
        color: #51403c;
        font-size: 13px;
        font-weight: 850;
        line-height: 1.55;
    }

    .referensi-desc {
        flex: 1;
        margin: 0;
        color: #8e7b75;
        font-size: 11.5px;
        line-height: 1.8;
    }

    .referensi-content .form-help {
        display: flex;
        align-items: center;
        gap: 5px;
        margin-top: 13px;
        color: var(--pink-dark);
        font-weight: 700;
    }

    .referensi-content .form-help::before {
        content: "style";
        font-family: 'Material Symbols Rounded';
        font-size: 15px;
    }

    /* EMPTY STATE */

    .referensi-empty {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 19px;
        border: 1px dashed #d9bdb5;
        border-radius: 14px;
        background: #fffaf6;
        color: #856f67;
        font-size: 12px;
        line-height: 1.85;
    }

    .referensi-empty::before {
        content: "info";
        flex: 0 0 auto;
        font-family: 'Material Symbols Rounded';
        color: var(--pink-dark);
        font-size: 22px;
    }

    /* SELECTED MODEL */

    .selected-reference {
        display: none;
        align-items: center;
        gap: 13px;
        margin-top: 23px;
        padding: 16px 18px;
        border: 1px solid #e7d1c9;
        border-radius: 15px;
        background: linear-gradient(110deg, #fbf0eb, #f8e9e5);
        color: #765951;
        font-size: 12px;
        line-height: 1.75;
        animation: pesananEnter .3s ease both;
    }

    .selected-reference.show {
        display: flex;
    }

    .selected-reference-icon {
        display: flex;
        flex: 0 0 39px;
        align-items: center;
        justify-content: center;
        width: 39px;
        height: 39px;
        border-radius: 13px;
        background: #ead5cc;
        color: var(--pink-dark);
    }

    .selected-reference-icon .material-symbols-rounded {
        font-size: 22px;
    }

    .selected-reference strong {
        color: #67464b;
    }

    /* BUTTONS */

    .pesanan-page .button-area {
        display: flex;
        flex-wrap: wrap;
        justify-content: flex-end;
        align-items: center;
        gap: 12px;
        margin-top: 42px;
        padding-top: 29px;
        border-top: 1px solid #eee3de;
    }

    .pesanan-page .btn-action {
        display: inline-flex !important;
        align-items: center;
        justify-content: center;
        gap: 9px;
        min-height: 50px;
        padding: 13px 24px;
        border: 1px solid transparent;
        border-radius: 13px;
        font-family: inherit;
        font-size: 12.5px;
        font-weight: 800;
        text-align: center;
        text-decoration: none !important;
        white-space: nowrap;
        cursor: pointer;
        transition: transform .22s ease, box-shadow .22s ease, background .22s ease, border-color .22s ease;
    }

    .pesanan-page .btn-action .material-symbols-rounded {
        font-size: 19px;
    }

    .pesanan-page .btn-submit {
        min-width: 195px;
        border-color: var(--pink-dark) !important;
        background: linear-gradient(135deg, #a7757b, #8e6269) !important;
        color: #fff !important;
        box-shadow: 0 6px 16px rgba(150,105,110,.22);
    }

    .pesanan-page .btn-submit:hover {
        transform: translateY(-2px);
        border-color: var(--pink-deep) !important;
        background: linear-gradient(135deg, #96696e, #80575d) !important;
        box-shadow: 0 10px 23px rgba(128,87,93,.25);
    }

    .pesanan-page .btn-submit .material-symbols-rounded:last-child {
        transition: transform .2s ease;
    }

    .pesanan-page .btn-submit:hover .material-symbols-rounded:last-child {
        transform: translateX(4px);
    }

    .pesanan-page .btn-cancel {
        min-width: 120px;
        border-color: #dfcec5;
        background: #fff;
        color: #79615a !important;
    }

    .pesanan-page .btn-cancel:hover {
        transform: translateY(-2px);
        border-color: #cda9a2;
        background: #f8eeea;
        color: var(--pink-dark) !important;
    }

    .pesanan-page .btn-action:focus-visible,
    .pesanan-page button:focus-visible {
        outline: 3px solid rgba(184,137,141,.45);
        outline-offset: 3px;
    }

    /* RESPONSIVE */

    @media (max-width: 1050px) {
        .referensi-category-menu,
        .referensi-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .pesanan-hero {
            min-height: 225px;
        }
    }

    @media (max-width: 700px) {
        .pesanan-hero {
            min-height: auto;
            padding: 30px 24px;
            border-radius: 21px;
        }

        .pesanan-hero-icon {
            flex-basis: 78px;
            width: 78px;
            height: 78px;
            border-radius: 23px;
        }

        .pesanan-hero-icon .material-symbols-rounded {
            font-size: 40px;
        }

        .form-grid {
            grid-template-columns: minmax(0, 1fr);
            gap: 20px;
        }

        .form-group.full {
            grid-column: auto;
        }

        .pesanan-card {
            padding: 25px 19px;
            border-radius: 20px;
        }

        .pesanan-section + .pesanan-section {
            margin-top: 34px;
            padding-top: 29px;
        }

        .section-heading {
            gap: 12px;
            margin-bottom: 22px;
        }

        .section-number {
            flex-basis: 43px;
            width: 43px;
            height: 43px;
            border-radius: 14px;
            font-size: 17px;
        }

        .section-title {
            font-size: 19px;
        }
    }

    @media (max-width: 560px) {
        .pesanan-page {
            padding-bottom: 25px;
        }

        .pesanan-hero {
            align-items: flex-start;
            gap: 12px;
            padding: 27px 20px;
            margin-bottom: 20px;
        }

        .pesanan-title {
            font-size: 29px;
        }

        .pesanan-subtitle {
            font-size: 12px;
            line-height: 1.8;
        }

        .pesanan-hero-icon {
            flex-basis: 48px;
            width: 48px;
            height: 48px;
            border-radius: 15px;
        }

        .pesanan-hero-icon .material-symbols-rounded {
            font-size: 26px;
        }

        .pesanan-eyebrow {
            margin-bottom: 12px;
            font-size: 9px;
        }

        .referensi-category-menu,
        .referensi-grid {
            grid-template-columns: 1fr;
            gap: 13px;
        }

        .referensi-category-btn {
            min-height: 175px;
            padding: 19px;
        }

        .referensi-category-btn.active {
            padding: 18px;
        }

        .category-icon {
            width: 51px;
            height: 51px;
            margin-bottom: 13px;
            border-radius: 15px;
        }

        .category-icon .material-symbols-rounded {
            font-size: 28px;
        }

        .category-card-content small {
            min-height: auto;
        }

        .referensi-image {
            height: 245px;
        }

        .referensi-subcategory-menu {
            gap: 8px;
        }

        .referensi-subcategory-btn {
            padding: 9px 13px;
            font-size: 11px;
        }

        .ukuran-wrapper {
            padding: 16px;
        }

        .ukuran-grid {
            grid-template-columns: 1fr;
            gap: 15px;
        }

        .pesanan-page .button-area {
            flex-direction: column-reverse;
            align-items: stretch;
            gap: 10px;
        }

        .pesanan-page .btn-action {
            width: 100%;
            min-width: 0;
        }

        .selected-reference {
            align-items: flex-start;
        }
    }

    @media (max-width: 380px) {
        .pesanan-hero {
            padding: 23px 16px;
        }

        .pesanan-title {
            font-size: 25px;
        }

        .pesanan-hero-icon {
            flex-basis: 42px;
            width: 42px;
            height: 42px;
        }

        .pesanan-hero-icon .material-symbols-rounded {
            font-size: 23px;
        }

        .pesanan-card {
            padding: 21px 15px;
        }

        .section-title {
            font-size: 17px;
        }

        .section-description {
            font-size: 11.5px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .pesanan-page *,
        .pesanan-page *::before,
        .pesanan-page *::after {
            transition: none !important;
            animation: none !important;
            scroll-behavior: auto !important;
        }
    }
</style>
@endsection

@section('content')
<div class="pesanan-page">

    {{-- HERO --}}
    <header class="pesanan-hero">
        <div class="pesanan-hero-content">
            <div class="pesanan-eyebrow">
                <span class="material-symbols-rounded" aria-hidden="true">design_services</span>
                Layanan JAITIN
            </div>

            <h1 class="pesanan-title">Wujudkan Pakaian Impian Anda</h1>

            <p class="pesanan-subtitle">
                Lengkapi detail pakaian, ukuran, dan tanggal penyelesaian yang
                diharapkan. Pilih referensi model untuk membantu penjahit
                memahami desain yang Anda inginkan.
            </p>
        </div>

        <div class="pesanan-hero-icon" aria-hidden="true">
            <span class="material-symbols-rounded">content_cut</span>
        </div>
    </header>

    <div class="pesanan-card">

        @if ($errors->any())
            <div class="error-box" role="alert" aria-live="polite">
                <span class="material-symbols-rounded" aria-hidden="true">error</span>
                <div>
                    <strong>Periksa kembali data pesanan Anda:</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <form action="{{ route('pelanggan.pesanan.store') }}" method="POST">
            @csrf

            {{-- BAGIAN 1 --}}
            <section class="pesanan-section" aria-labelledby="informasi-pesanan-title">

                <div class="section-heading">
                    <span class="section-number">01</span>
                    <div>
                        <h2 class="section-title" id="informasi-pesanan-title">
                            Informasi Pesanan
                        </h2>
                        <p class="section-description">
                            Ceritakan kebutuhan pakaian dan detail pengerjaan yang Anda inginkan.
                        </p>
                    </div>
                </div>

                <div class="form-grid">

                    <div class="form-group">
                        <label class="form-label" for="jenis_pakaian">
                            Jenis Pakaian <span class="required">*</span>
                        </label>

                        <select id="jenis_pakaian" name="jenis_pakaian" class="form-select" required>
                            <option value="">Pilih jenis pakaian</option>

                            @foreach ([
                                'Kebaya',
                                'Pakaian',
                                'Dress',
                                'Perbaikan Pakaian',
                                'Permak'
                            ] as $jenis)
                                <option value="{{ $jenis }}" @selected(old('jenis_pakaian') === $jenis)>
                                    {{ $jenis === 'Permak' ? 'Permak / Penyesuaian Ukuran' : $jenis }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="model_pakaian">
                            Model Pakaian
                        </label>

                        <input
                            id="model_pakaian"
                            type="text"
                            name="model_pakaian"
                            class="form-control"
                            value="{{ old('model_pakaian') }}"
                            placeholder="Contoh: Dress panjang lengan panjang"
                        >
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="jumlah">
                            Jumlah <span class="required">*</span>
                        </label>

                        <input
                            id="jumlah"
                            type="number"
                            name="jumlah"
                            class="form-control"
                            value="{{ old('jumlah', 1) }}"
                            min="1"
                            step="1"
                            required
                        >

                        <small class="form-help">
                            Masukkan jumlah pakaian yang ingin dijahit atau diperbaiki.
                        </small>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="tanggal_harapan">
                            Tanggal yang Diharapkan <span class="required">*</span>
                        </label>

                        <input
                            id="tanggal_harapan"
                            type="date"
                            name="tanggal_harapan"
                            class="form-control"
                            value="{{ old('tanggal_harapan') }}"
                            min="{{ now()->toDateString() }}"
                            required
                        >

                        <small class="form-help">
                            Pilih tanggal target penyelesaian pesanan Anda.
                        </small>
                    </div>

                    {{-- INPUT UKURAN TERPISAH --}}
                    <div class="form-group full">
                        <div class="ukuran-wrapper">

                            <div class="ukuran-heading">
                                <span class="material-symbols-rounded" aria-hidden="true">
                                    straighten
                                </span>
                                Detail Ukuran Pakaian
                                <span class="required">*</span>
                            </div>

                            <p class="ukuran-description">
                                Masukkan ukuran pakaian dalam satuan sentimeter (cm).
                                Isi ukuran yang sesuai dengan kebutuhan pakaian Anda.
                                Minimal satu ukuran harus diisi.
                            </p>

                            @php
                                $daftarUkuran = [
                                    'lingkar_dada' => 'Lingkar Dada',
                                    'lingkar_pinggang' => 'Lingkar Pinggang',
                                    'lingkar_pinggul' => 'Lingkar Pinggul',
                                    'lebar_bahu' => 'Lebar Bahu',
                                    'panjang_baju' => 'Panjang Baju',
                                    'panjang_lengan' => 'Panjang Lengan',
                                    'panjang_rok_celana' => 'Panjang Rok / Celana',
                                ];
                            @endphp

                            <div class="ukuran-grid">

                                @foreach ($daftarUkuran as $key => $label)
                                    <div class="ukuran-input-group">

                                        <label for="ukuran_{{ $key }}">
                                            {{ $label }}
                                        </label>

                                        <div class="ukuran-input-wrap">
                                            <input
                                                type="number"
                                                id="ukuran_{{ $key }}"
                                                name="ukuran[{{ $key }}]"
                                                value="{{ old('ukuran.' . $key) }}"
                                                min="0"
                                                step="0.1"
                                                placeholder="Masukkan ukuran"
                                            >

                                            <span class="ukuran-satuan">cm</span>
                                        </div>

                                        @error('ukuran.' . $key)
                                            <small class="form-help" style="color:#bd6875;">
                                                {{ $message }}
                                            </small>
                                        @enderror

                                    </div>
                                @endforeach

                            </div>
                        </div>
                    </div>

                    <div class="form-group full">
                        <label class="form-label" for="catatan">
                            Catatan Tambahan
                        </label>

                        <textarea
                            id="catatan"
                            name="catatan"
                            placeholder="Tuliskan detail tambahan, pilihan bahan, warna, atau permintaan khusus..."
                        >{{ old('catatan') }}</textarea>
                    </div>

                </div>
            </section>

            {{-- BAGIAN 2 --}}
            <section class="pesanan-section" aria-labelledby="referensi-title">

                <div class="section-heading">
                    <span class="section-number">02</span>
                    <div>
                        <h2 class="section-title" id="referensi-title">
                            Referensi Model dari Penjahit
                        </h2>
                        <p class="section-description">
                            Temukan inspirasi model pakaian melalui katalog JAITIN.
                        </p>
                    </div>
                </div>

                <p class="referensi-info">
                    <span class="material-symbols-rounded" aria-hidden="true">lightbulb</span>
                    Pilih kategori pakaian terlebih dahulu. Untuk Kebaya dan Dress,
                    pilih jenis model sebelum melihat foto. Untuk Perbaikan Pakaian,
                    seluruh foto referensi akan langsung ditampilkan.
                </p>

                @php
                    $idPilihanLama = old(
                        'model_katalog_id',
                        old('referensi_pilihan')
                    );

                    $kategoriGroups = collect($referensiModel ?? [])
                        ->where('aktif', 1)
                        ->groupBy(function ($item) {
                            return strtolower(trim($item->kategori ?? 'lainnya'));
                        });

                    $namaKategori = [
                        'kebaya' => 'Kebaya',
                        'dress' => 'Dress',
                        'pakaian' => 'Pakaian',
                        'perbaikan' => 'Perbaikan Pakaian',
                        'perbaikan pakaian' => 'Perbaikan Pakaian',
                        'permak' => 'Permak',
                    ];

                    $kategoriPerbaikan = [
                        'perbaikan',
                        'perbaikan pakaian',
                        'permak',
                    ];
                @endphp

                <input
                    type="hidden"
                    name="model_katalog_id"
                    id="model_katalog_id"
                    value="{{ $idPilihanLama }}"
                >

                @if ($kategoriGroups->isNotEmpty())

                    <h3 class="referensi-subcategory-title">
                        1. Pilih Kategori Pakaian
                    </h3>

                    <div class="referensi-category-menu" id="referensiCategoryMenu">

                        @foreach ($kategoriGroups as $kategori => $modelsDalamKategori)

                            @php
                                $iconKategori = match ($kategori) {
                                    'dress' => 'checkroom',
                                    'kebaya' => 'styler',
                                    'perbaikan', 'perbaikan pakaian', 'permak' => 'handyman',
                                    'pakaian' => 'apparel',
                                    default => 'content_cut',
                                };

                                $deskripsiKategori = match ($kategori) {
                                    'dress' => 'Pilihan model dress untuk berbagai acara.',
                                    'kebaya' => 'Koleksi model kebaya dengan berbagai desain.',
                                    'perbaikan', 'perbaikan pakaian', 'permak' => 'Perbaikan, permak, dan penyesuaian pakaian.',
                                    'pakaian' => 'Berbagai pilihan model pakaian.',
                                    default => 'Lihat koleksi model pakaian tersedia.',
                                };

                                $isKategoriPerbaikan = in_array(
                                    $kategori,
                                    $kategoriPerbaikan,
                                    true
                                );
                            @endphp

                            <button
                                type="button"
                                class="referensi-category-btn"
                                data-kategori-key="{{ md5($kategori) }}"
                                data-is-repair="{{ $isKategoriPerbaikan ? '1' : '0' }}"
                                aria-pressed="false"
                            >
                                <span class="category-icon">
                                    <span class="material-symbols-rounded" aria-hidden="true">
                                        {{ $iconKategori }}
                                    </span>
                                </span>

                                <span class="category-card-content">
                                    <strong>
                                        {{ $namaKategori[$kategori] ?? ucwords($kategori) }}
                                    </strong>

                                    <small>{{ $deskripsiKategori }}</small>

                                    <span class="category-total">
                                        <span class="material-symbols-rounded" aria-hidden="true">collections</span>
                                        {{ $modelsDalamKategori->count() }} Model tersedia
                                    </span>
                                </span>

                                <span class="category-arrow" aria-hidden="true">
                                    <span class="material-symbols-rounded">arrow_forward</span>
                                </span>
                            </button>

                        @endforeach

                    </div>

                    {{-- PILIH JENIS MODEL --}}
                    <div id="referensiSubcategorySection">

                        <h3 class="referensi-subcategory-title">
                            2. Pilih Jenis Model
                        </h3>

                        <div class="referensi-subcategory-menu" id="referensiSubcategoryMenu">

                            @foreach ($kategoriGroups as $kategori => $modelsDalamKategori)

                                @php
                                    $kategoriKey = md5($kategori);

                                    $subkategoriGroups = $modelsDalamKategori->groupBy(
                                        fn ($item) => trim($item->jenis_model ?: 'Lainnya')
                                    );
                                @endphp

                                @foreach ($subkategoriGroups as $subkategori => $modelsDalamSubkategori)
                                    <button
                                        type="button"
                                        class="referensi-subcategory-btn referensi-hidden"
                                        data-kategori-key="{{ $kategoriKey }}"
                                        data-subkategori-key="{{ md5($subkategori) }}"
                                        aria-pressed="false"
                                    >
                                        {{ $subkategori }}
                                    </button>
                                @endforeach

                            @endforeach

                        </div>

                        <p class="referensi-category-description">
                            Pilih salah satu jenis model untuk menampilkan foto-foto referensi yang tersedia.
                        </p>

                    </div>

                    {{-- GALERI MODEL --}}
                    <h3 class="referensi-gallery-title" id="referensiGalleryTitle">
                        3. Pilih Foto Model
                    </h3>

                    <div class="referensi-grid" id="referensiGallery">

                        @foreach ($kategoriGroups as $kategori => $modelsDalamKategori)

                            @php
                                $kategoriKey = md5($kategori);

                                $isKategoriPerbaikan = in_array(
                                    $kategori,
                                    $kategoriPerbaikan,
                                    true
                                );

                                $kategoriPakaian = match ($kategori) {
                                    'kebaya' => 'Kebaya',
                                    'dress' => 'Dress',
                                    'perbaikan', 'perbaikan pakaian' => 'Perbaikan Pakaian',
                                    'permak' => 'Permak',
                                    default => 'Pakaian',
                                };
                            @endphp

                            @foreach ($modelsDalamKategori as $model)

                                @php
                                    $subkategori = trim($model->jenis_model ?: 'Lainnya');
                                    $subkategoriKey = md5($subkategori);

                                    $isSelected = (string) $idPilihanLama ===
                                                  (string) $model->id;
                                @endphp

                                <div
                                    class="referensi-option referensi-hidden"
                                    data-kategori-key="{{ $kategoriKey }}"
                                    data-subkategori-key="{{ $subkategoriKey }}"
                                >

                                    <input
                                        type="radio"
                                        class="referensi-radio"
                                        id="referensi_model_{{ $model->id }}"
                                        name="referensi_kartu_tampilan"
                                        value="{{ $model->id }}"
                                        data-id="{{ $model->id }}"
                                        data-nama="{{ $model->nama_model }}"
                                        data-kategori="{{ $kategori }}"
                                        data-jenis-model="{{ $isKategoriPerbaikan ? '' : $subkategori }}"
                                        data-jenis-pakaian="{{ $kategoriPakaian }}"
                                        data-kategori-key="{{ $kategoriKey }}"
                                        data-subkategori-key="{{ $subkategoriKey }}"
                                        data-is-repair="{{ $isKategoriPerbaikan ? '1' : '0' }}"
                                        @checked($isSelected)
                                    >

                                    <label
                                        for="referensi_model_{{ $model->id }}"
                                        class="referensi-card"
                                    >
                                        <div class="referensi-image-wrap">
                                            <img
                                                src="{{ \Illuminate\Support\Facades\Storage::url($model->foto) }}"
                                                alt="Referensi {{ $model->nama_model }}"
                                                class="referensi-image"
                                                loading="lazy"
                                            >

                                            <span class="referensi-check" aria-hidden="true">
                                                <span class="material-symbols-rounded">check</span>
                                            </span>
                                        </div>

                                        <div class="referensi-content">
                                            <div class="referensi-name">
                                                {{ $model->nama_model }}
                                            </div>

                                            <p class="referensi-desc">
                                                {{ $model->deskripsi ?: 'Referensi model pakaian dari katalog JAITIN.' }}
                                            </p>

                                            <small class="form-help">
                                                {{ $isKategoriPerbaikan ? 'Perbaikan Pakaian' : $subkategori }}
                                            </small>
                                        </div>
                                    </label>

                                </div>

                            @endforeach

                        @endforeach

                    </div>

                    <div id="referensiEmpty" class="referensi-empty referensi-hidden">
                        Belum ada foto untuk kategori ini. Silakan pilih kategori
                        lainnya atau hubungi admin JAITIN.
                    </div>

                    <small class="form-help">
                        Klik salah satu foto untuk memilih model pakaian.
                    </small>

                @else

                    <div class="referensi-empty">
                        Belum ada katalog referensi model yang tersedia.
                        Silakan hubungi admin atau jelaskan model pakaian yang
                        diinginkan pada kolom catatan tambahan.
                    </div>

                @endif

                <div
                    id="selectedReference"
                    class="selected-reference"
                    aria-live="polite"
                >
                    <span class="selected-reference-icon" aria-hidden="true">
                        <span class="material-symbols-rounded">check_circle</span>
                    </span>

                    <span>
                        Model yang dipilih:
                        <strong id="selectedReferenceName"></strong>
                    </span>
                </div>

            </section>

            {{-- BUTTONS --}}
            <div class="button-area">

                <a href="{{ route('dashboard') }}" class="btn-action btn-cancel">
                    <span class="material-symbols-rounded" aria-hidden="true">close</span>
                    Batal
                </a>

                <button type="submit" class="btn-action btn-submit">
                    <span class="material-symbols-rounded" aria-hidden="true">send</span>
                    Kirim Pesanan
                    <span class="material-symbols-rounded" aria-hidden="true">arrow_forward</span>
                </button>

            </div>

        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const categoryButtons = document.querySelectorAll('.referensi-category-btn');
    const subcategoryButtons = document.querySelectorAll('.referensi-subcategory-btn');
    const referenceCards = document.querySelectorAll('.referensi-option');
    const referenceRadios = document.querySelectorAll('.referensi-radio');

    const modelKatalogId = document.getElementById('model_katalog_id');
    const selectedReference = document.getElementById('selectedReference');
    const selectedReferenceName = document.getElementById('selectedReferenceName');
    const emptyMessage = document.getElementById('referensiEmpty');

    const subcategorySection = document.getElementById('referensiSubcategorySection');
    const galleryTitle = document.getElementById('referensiGalleryTitle');

    const jenisPakaian = document.getElementById('jenis_pakaian');
    const modelPakaian = document.getElementById('model_pakaian');
    const dateInput = document.getElementById('tanggal_harapan');

    if (!modelKatalogId) {
        return;
    }

    let activeCategory = null;
    let activeSubcategory = null;

    /*
    |--------------------------------------------------------------------------
    | TAMPILKAN KATEGORI
    |--------------------------------------------------------------------------
    */

    function showCategory(categoryKey, preferredSubcategory = null) {

        activeCategory = categoryKey;
        activeSubcategory = null;

        categoryButtons.forEach(function (button) {
            const isActive = button.dataset.kategoriKey === categoryKey;

            button.classList.toggle('active', isActive);
            button.setAttribute('aria-pressed', isActive ? 'true' : 'false');
        });

        const selectedCategoryButton = Array.from(categoryButtons).find(
            button => button.dataset.kategoriKey === categoryKey
        );

        const isRepair = selectedCategoryButton?.dataset.isRepair === '1';

        if (subcategorySection) {
            subcategorySection.classList.toggle('referensi-hidden', isRepair);
        }

        if (galleryTitle) {
            galleryTitle.textContent = isRepair
                ? '2. Pilih Foto Referensi Perbaikan'
                : '3. Pilih Foto Model';
        }

        if (isRepair) {

            subcategoryButtons.forEach(function (button) {
                button.classList.add('referensi-hidden');
                button.classList.remove('active');
                button.setAttribute('aria-pressed', 'false');
            });

            activeSubcategory = null;

            showGallery(categoryKey, null);

            return;
        }

        const availableSubcategories = [];

        subcategoryButtons.forEach(function (button) {

            const isMatch = button.dataset.kategoriKey === categoryKey;

            button.classList.toggle('referensi-hidden', !isMatch);
            button.classList.remove('active');
            button.setAttribute('aria-pressed', 'false');

            if (isMatch) {
                availableSubcategories.push(button);
            }
        });

        let selectedSubcategory = availableSubcategories.find(
            button => button.dataset.subkategoriKey === preferredSubcategory
        );

        if (!selectedSubcategory) {
            selectedSubcategory = availableSubcategories[0];
        }

        if (selectedSubcategory) {
            showSubcategory(
                categoryKey,
                selectedSubcategory.dataset.subkategoriKey
            );
        } else {
            showGallery(categoryKey, null);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | TAMPILKAN SUBKATEGORI
    |--------------------------------------------------------------------------
    */

    function showSubcategory(categoryKey, subcategoryKey) {

        activeCategory = categoryKey;
        activeSubcategory = subcategoryKey;

        subcategoryButtons.forEach(function (button) {

            const isMatch =
                button.dataset.kategoriKey === categoryKey &&
                button.dataset.subkategoriKey === subcategoryKey;

            button.classList.toggle('active', isMatch);
            button.setAttribute('aria-pressed', isMatch ? 'true' : 'false');
        });

        showGallery(categoryKey, subcategoryKey);
    }

    /*
    |--------------------------------------------------------------------------
    | FILTER GALERI
    |--------------------------------------------------------------------------
    */

    function showGallery(categoryKey, subcategoryKey) {

        let visibleCount = 0;

        referenceCards.forEach(function (card) {

            const isMatch =
                card.dataset.kategoriKey === categoryKey &&
                (
                    subcategoryKey === null ||
                    card.dataset.subkategoriKey === subcategoryKey
                );

            card.classList.toggle('referensi-hidden', !isMatch);

            if (isMatch) {
                visibleCount++;
            }
        });

        if (emptyMessage) {
            emptyMessage.classList.toggle('referensi-hidden', visibleCount > 0);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | KLIK KATEGORI
    |--------------------------------------------------------------------------
    */

    categoryButtons.forEach(function (button) {
        button.addEventListener('click', function () {
            showCategory(button.dataset.kategoriKey);
        });
    });

    /*
    |--------------------------------------------------------------------------
    | KLIK JENIS MODEL
    |--------------------------------------------------------------------------
    */

    subcategoryButtons.forEach(function (button) {
        button.addEventListener('click', function () {
            showSubcategory(
                button.dataset.kategoriKey,
                button.dataset.subkategoriKey
            );
        });
    });

    /*
    |--------------------------------------------------------------------------
    | SINKRONISASI PILIHAN MODEL
    |--------------------------------------------------------------------------
    */

    function syncReferenceSelection(radio) {

        if (!radio) {
            modelKatalogId.value = '';

            if (selectedReferenceName) {
                selectedReferenceName.textContent = '';
            }

            if (selectedReference) {
                selectedReference.classList.remove('show');
            }

            return;
        }

        const id = radio.dataset.id || '';
        const nama = radio.dataset.nama || 'Model dipilih';
        const jenis = radio.dataset.jenisPakaian || '';
        const subkategori = radio.dataset.jenisModel || '';

        modelKatalogId.value = id;

        if (selectedReferenceName && selectedReference) {
            selectedReferenceName.textContent =
                nama + (subkategori ? ' - ' + subkategori : '');

            selectedReference.classList.add('show');
        }

        if (jenisPakaian && jenis) {

            const tersedia = Array.from(jenisPakaian.options)
                .some(option => option.value === jenis);

            if (tersedia) {
                jenisPakaian.value = jenis;
            }
        }

        if (modelPakaian) {
            modelPakaian.value = nama;
        }
    }

    /*
    |--------------------------------------------------------------------------
    | PILIH FOTO REFERENSI
    |--------------------------------------------------------------------------
    */

    referenceRadios.forEach(function (radio) {
        radio.addEventListener('change', function () {
            syncReferenceSelection(radio);
        });
    });

    /*
    |--------------------------------------------------------------------------
    | PULIHKAN PILIHAN JIKA VALIDASI GAGAL
    |--------------------------------------------------------------------------
    */

    const selectedRadio = document.querySelector('.referensi-radio:checked');

    if (selectedRadio) {

        showCategory(
            selectedRadio.dataset.kategoriKey,
            selectedRadio.dataset.subkategoriKey
        );

        syncReferenceSelection(selectedRadio);

    } else if (categoryButtons.length > 0) {

        showCategory(categoryButtons[0].dataset.kategoriKey);

    }

    /*
    |--------------------------------------------------------------------------
    | TANGGAL MINIMAL HARI INI
    |--------------------------------------------------------------------------
    */

    if (dateInput) {

        const today = new Date();

        dateInput.min = [
            today.getFullYear(),
            String(today.getMonth() + 1).padStart(2, '0'),
            String(today.getDate()).padStart(2, '0')
        ].join('-');
    }

});
</script>
@endsection