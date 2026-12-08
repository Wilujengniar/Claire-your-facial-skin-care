<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Treatment - CLAIRE</title>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        /* Warna tema yang berubah halus saat treatment diganti */
        @property --c1 {
            syntax: "<color>";
            inherits: true;
            initial-value: #4a8f7b;
        }

        @property --c2 {
            syntax: "<color>";
            inherits: true;
            initial-value: #2f6f68;
        }

        :root {
            --c1: #4a8f7b;
            --c2: #2f6f68;
            transition: --c1 0.7s ease, --c2 0.7s ease;

            --bg-1: #e3eee6;
            --bg-2: #f4f8f5;
            --white: #ffffff;
            --soft: #f6f8f6;
            --line: #e6ece7;
            --ink: #1f2a24;
            --muted: #86908a;
            --brand: #2b7a5f;
            --deep: #24442f;
            --lime: #a6d65e;
            --lime-ink: #37652a;
            --bad: #b03a2e;
            --bad-bg: #fbe3df;
            --font: "Plus Jakarta Sans", system-ui, -apple-system, "Segoe UI", Arial, sans-serif;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: var(--font);
            font-size: 14.5px;
            color: var(--ink);
            background:
                radial-gradient(900px 400px at 10% -5%, #cfe6d7 0%, transparent 60%),
                radial-gradient(700px 400px at 100% 0%, #e6f1c9 0%, transparent 55%),
                linear-gradient(180deg, var(--bg-1), var(--bg-2));
            background-attachment: fixed;
            min-height: 100vh;
            padding: 28px 20px 60px;
        }

        button,
        input,
        select,
        textarea {
            font-family: inherit;
            font-size: inherit;
            color: inherit;
        }

        .hidden {
            display: none !important;
        }

        [hidden] {
            display: none !important;
        }

        .ic {
            width: 20px;
            height: 20px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.8;
            stroke-linecap: round;
            stroke-linejoin: round;
            flex-shrink: 0;
        }

        /* ================= LAYOUT ================= */

        .container {
            max-width: 1160px;
            margin: auto;
        }

        .topbar {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 26px;
        }

        .logo {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: var(--brand);
            color: #fff;
            display: grid;
            place-items: center;
            font-weight: 800;
            font-size: 20px;
        }

        .brand-name {
            font-weight: 800;
            letter-spacing: 0.22em;
            color: var(--deep);
        }

        .page-head {
            margin-bottom: 26px;
        }

        .page-title {
            font-size: 38px;
            font-weight: 800;
            letter-spacing: -0.02em;
            line-height: 1.1;
            color: var(--deep);
        }

        .page-sub {
            margin-top: 10px;
            color: var(--muted);
            font-size: 15.5px;
        }

        .layout {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 380px;
            gap: 28px;
            align-items: start;
        }

        /* ================= KARTU BAGIAN ================= */

        .booking-card {
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        .section {
            background: var(--white);
            border: 1px solid var(--line);
            border-radius: 22px;
            padding: 26px 28px;
            box-shadow: 0 10px 30px rgba(40, 90, 65, 0.06);
        }

        .section-head {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 20px;
        }

        .step {
            width: 34px;
            height: 34px;
            border-radius: 11px;
            background: #e8f4dc;
            color: var(--lime-ink);
            display: grid;
            place-items: center;
            font-weight: 800;
            font-size: 15px;
            flex-shrink: 0;
        }

        .section-title {
            font-size: 19px;
            font-weight: 700;
            color: var(--deep);
        }

        .section-hint {
            margin-top: 2px;
            color: var(--muted);
            font-size: 12.5px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group:last-child {
            margin-bottom: 0;
        }

        .field-label {
            display: block;
            margin-bottom: 9px;
            font-size: 13px;
            font-weight: 700;
            color: #4b5a51;
        }

        input[type="text"],
        input[type="date"],
        textarea {
            width: 100%;
            padding: 14px 16px;
            border: 1.5px solid var(--line);
            border-radius: 14px;
            background: var(--soft);
            outline: none;
            transition: 0.2s;
        }

        input[type="text"]:focus,
        input[type="date"]:focus,
        textarea:focus {
            background: #fff;
            border-color: var(--brand);
            box-shadow: 0 0 0 4px rgba(43, 122, 95, 0.12);
        }

        textarea {
            resize: none;
            height: 110px;
            line-height: 1.6;
        }

        small.helper {
            display: block;
            margin-top: 9px;
            color: var(--muted);
            font-size: 12.5px;
        }

        /* ================= PANGGUNG TREATMENT (ANIMASI) ================= */

        .stage {
            position: relative;
            overflow: hidden;
            display: grid;
            grid-template-columns: 170px minmax(0, 1fr);
            align-items: center;
            gap: 24px;
            margin-bottom: 20px;
            padding: 26px 28px;
            border-radius: 22px;
            color: #fff;
            background: linear-gradient(135deg, var(--c1), var(--c2));
            box-shadow: 0 18px 36px rgba(0, 0, 0, 0.14);
            isolation: isolate;
        }

        .stage::before {
            content: "";
            position: absolute;
            right: -80px;
            top: -90px;
            width: 280px;
            height: 280px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
            z-index: -1;
        }

        .bubble {
            position: absolute;
            bottom: -30px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.16);
            border: 1px solid rgba(255, 255, 255, 0.28);
            animation: rise linear infinite;
            z-index: -1;
        }

        .bubble.b1 {
            left: 6%;
            width: 18px;
            height: 18px;
            animation-duration: 7s;
        }

        .bubble.b2 {
            left: 24%;
            width: 10px;
            height: 10px;
            animation-duration: 5.5s;
            animation-delay: 1.2s;
        }

        .bubble.b3 {
            left: 52%;
            width: 24px;
            height: 24px;
            animation-duration: 9s;
            animation-delay: 0.5s;
        }

        .bubble.b4 {
            left: 74%;
            width: 12px;
            height: 12px;
            animation-duration: 6s;
            animation-delay: 2s;
        }

        .bubble.b5 {
            left: 90%;
            width: 20px;
            height: 20px;
            animation-duration: 8s;
            animation-delay: 3s;
        }

        @keyframes rise {
            0% {
                transform: translateY(0) scale(0.8);
                opacity: 0;
            }

            15% {
                opacity: 1;
            }

            100% {
                transform: translateY(-190px) scale(1.15);
                opacity: 0;
            }
        }

        .art {
            position: relative;
            width: 160px;
            height: 160px;
            display: grid;
            place-items: center;
        }

        .ring {
            position: absolute;
            inset: 0;
            border-radius: 50%;
            border: 2px dashed rgba(255, 255, 255, 0.5);
            animation: spin 22s linear infinite;
        }

        .wave {
            position: absolute;
            inset: 14px;
            border-radius: 50%;
            border: 2px solid rgba(255, 255, 255, 0.7);
            opacity: 0;
            pointer-events: none;
        }

        .orbit {
            position: absolute;
            inset: -6px;
            animation: spin 11s linear infinite reverse;
        }

        .orbit i {
            position: absolute;
            width: 9px;
            height: 9px;
            border-radius: 50%;
            background: #fff;
            box-shadow: 0 0 12px rgba(255, 255, 255, 0.9);
        }

        .orbit i:nth-child(1) {
            top: 0;
            left: 50%;
        }

        .orbit i:nth-child(2) {
            bottom: 14px;
            left: 8px;
            width: 6px;
            height: 6px;
        }

        .orbit i:nth-child(3) {
            bottom: 22px;
            right: 4px;
            width: 7px;
            height: 7px;
        }

        .glyph-wrap {
            position: relative;
            width: 118px;
            height: 118px;
            display: grid;
            place-items: center;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.18);
            border: 1.5px solid rgba(255, 255, 255, 0.45);
            backdrop-filter: blur(2px);
            overflow: hidden;
        }

        .glyph {
            width: 62px;
            height: 62px;
            fill: none;
            stroke: #fff;
            stroke-width: 1.35;
            stroke-linecap: round;
            stroke-linejoin: round;
            filter: drop-shadow(0 4px 10px rgba(0, 0, 0, 0.2));
        }

        .stage-img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .stage-info>* {
            display: block;
        }

        .stage-tag {
            width: fit-content;
            padding: 5px 12px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.22);
            font-size: 11.5px;
            font-weight: 700;
            letter-spacing: 0.04em;
        }

        .stage-info h3 {
            margin-top: 12px;
            font-size: 26px;
            font-weight: 800;
            letter-spacing: -0.01em;
            line-height: 1.15;
        }

        .stage-info p {
            margin-top: 8px;
            color: rgba(255, 255, 255, 0.82);
            font-size: 14px;
            line-height: 1.55;
        }

        .stage-price {
            margin-top: 14px;
            font-size: 24px;
            font-weight: 800;
            color: var(--lime);
            font-variant-numeric: tabular-nums;
        }

        /* Animasi idle (terus bergerak pelan) */

        .stage[data-anim="bounce"] .glyph {
            animation: bounce 2.2s ease-in-out infinite;
        }

        .stage[data-anim="spin"] .glyph {
            animation: spin 14s linear infinite;
        }

        .stage[data-anim="pulse"] .glyph {
            animation: pulse 2s ease-in-out infinite;
        }

        .stage[data-anim="tilt"] .glyph {
            animation: tilt 2.6s ease-in-out infinite;
            transform-origin: 50% 20%;
        }

        .stage[data-anim="shine"] .glyph {
            animation: shine 2.4s ease-in-out infinite;
        }

        .stage[data-anim="float"] .glyph {
            animation: float 3s ease-in-out infinite;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        @keyframes bounce {

            0%,
            100% {
                transform: translateY(0) scaleY(1);
            }

            45% {
                transform: translateY(-9px) scaleY(1.05);
            }

            60% {
                transform: translateY(0) scaleY(0.94);
            }
        }

        @keyframes pulse {

            0%,
            100% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.12);
            }
        }

        @keyframes tilt {

            0%,
            100% {
                transform: rotate(-9deg);
            }

            50% {
                transform: rotate(9deg);
            }
        }

        @keyframes shine {

            0%,
            100% {
                transform: scale(1);
                filter: drop-shadow(0 0 0 rgba(255, 255, 255, 0));
            }

            50% {
                transform: scale(1.1) rotate(4deg);
                filter: drop-shadow(0 0 14px rgba(255, 255, 255, 0.95));
            }
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-8px);
            }
        }

        /* Animasi saat treatment DIGANTI */

        .stage.swap .glyph-wrap {
            animation: pop 0.75s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        .stage.swap .wave {
            animation: wave 0.9s ease-out;
        }

        .stage.swap .stage-info>* {
            animation: slideUp 0.55s ease both;
        }

        .stage.swap .stage-info>*:nth-child(2) {
            animation-delay: 0.06s;
        }

        .stage.swap .stage-info>*:nth-child(3) {
            animation-delay: 0.12s;
        }

        .stage.swap .stage-info>*:nth-child(4) {
            animation-delay: 0.18s;
        }

        @keyframes pop {
            0% {
                transform: scale(0.2) rotate(-40deg);
                opacity: 0;
            }

            60% {
                transform: scale(1.14) rotate(6deg);
                opacity: 1;
            }

            100% {
                transform: scale(1) rotate(0);
            }
        }

        @keyframes wave {
            0% {
                transform: scale(0.6);
                opacity: 0.9;
            }

            100% {
                transform: scale(1.55);
                opacity: 0;
            }
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(16px);
            }

            to {
                opacity: 1;
                transform: none;
            }
        }

        .spark {
            position: absolute;
            left: 50%;
            top: 50%;
            width: 10px;
            height: 10px;
            margin: -5px 0 0 -5px;
            background: #fff;
            border-radius: 50%;
            box-shadow: 0 0 10px rgba(255, 255, 255, 0.95);
            pointer-events: none;
            z-index: 3;
        }

        .spark.star {
            border-radius: 2px;
            transform: rotate(45deg);
        }

        /* ================= KARTU PILIHAN (RADIO) ================= */

        .opt {
            position: relative;
            display: block;
            cursor: pointer;
        }

        .opt input {
            position: absolute;
            opacity: 0;
            inset: 0;
            width: 100%;
            height: 100%;
            margin: 0;
            cursor: pointer;
        }

        .opt .body {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 15px 16px;
            border: 1.5px solid var(--line);
            border-radius: 16px;
            background: var(--soft);
            transition: 0.2s;
        }

        .opt:hover .body {
            border-color: #bcd8c6;
            background: #fff;
            transform: translateY(-2px);
        }

        .opt input:checked+.body {
            border-color: var(--brand);
            background: #f0f9f3;
            box-shadow: 0 0 0 4px rgba(43, 122, 95, 0.1);
            animation: pick 0.5s ease;
        }

        .opt input:focus-visible+.body {
            outline: 2px solid var(--brand);
            outline-offset: 2px;
        }

        @keyframes pick {
            0% {
                transform: scale(0.97);
            }

            50% {
                transform: scale(1.025);
                box-shadow: 0 0 0 10px rgba(43, 122, 95, 0.12);
            }

            100% {
                transform: scale(1);
            }
        }

        .opt .tick {
            width: 22px;
            height: 22px;
            border-radius: 50%;
            border: 2px solid #cfd8d2;
            background: #fff;
            flex-shrink: 0;
            margin-left: auto;
            display: grid;
            place-items: center;
            transition: 0.2s;
        }

        .opt .tick::after {
            content: "";
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: #fff;
            transform: scale(0);
            transition: 0.25s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        .opt input:checked+.body .tick {
            background: var(--brand);
            border-color: var(--brand);
        }

        .opt input:checked+.body .tick::after {
            transform: scale(1);
        }

        .opt .icon {
            position: relative;
            overflow: hidden;
            width: 42px;
            height: 42px;
            border-radius: 13px;
            background: #e6efe8;
            color: var(--brand);
            display: grid;
            place-items: center;
            flex-shrink: 0;
            transition: 0.2s;
        }

        .opt .icon img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .opt input:checked+.body .icon {
            background: var(--brand);
            color: #fff;
            animation: iconPop 0.6s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        @keyframes iconPop {
            0% {
                transform: scale(0.6) rotate(-20deg);
            }

            100% {
                transform: none;
            }
        }

        .opt .text {
            min-width: 0;
        }

        .opt .text b {
            display: block;
            font-size: 14.5px;
            font-weight: 700;
        }

        .opt .text span {
            display: block;
            margin-top: 2px;
            color: var(--muted);
            font-size: 12.5px;
        }

        .opt-grid {
            display: grid;
            gap: 12px;
        }

        .opt-grid.two {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .treatment-price {
            color: var(--brand);
            font-weight: 800;
            font-size: 14px;
        }

        /* ================= JAM (CHIP) ================= */

        .time-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(86px, 1fr));
            gap: 10px;
        }

        .chip {
            position: relative;
            display: block;
            cursor: pointer;
        }

        .chip input {
            position: absolute;
            opacity: 0;
            inset: 0;
            width: 100%;
            height: 100%;
            margin: 0;
            cursor: pointer;
        }

        .chip span {
            display: block;
            padding: 12px 6px;
            text-align: center;
            border: 1.5px solid var(--line);
            border-radius: 12px;
            background: var(--soft);
            font-weight: 700;
            font-variant-numeric: tabular-nums;
            transition: 0.2s;
        }

        .chip:hover span {
            border-color: #bcd8c6;
            background: #fff;
        }

        .chip input:checked+span {
            background: var(--brand);
            border-color: var(--brand);
            color: #fff;
            box-shadow: 0 8px 18px rgba(43, 122, 95, 0.28);
        }

        .chip input:focus-visible+span {
            outline: 2px solid var(--brand);
            outline-offset: 2px;
        }

        .chip input:disabled {
            cursor: not-allowed;
        }

        .chip input:disabled+span {
            background: #f1f3f1;
            border-color: #f1f3f1;
            color: #b9c0bb;
            text-decoration: line-through;
            box-shadow: none;
        }

        /* ALAMAT */

        #addressBox {
            margin-top: 18px;
            animation: slide 0.3s ease;
        }

        @keyframes slide {
            from {
                opacity: 0;
                transform: translateY(-6px);
            }

            to {
                opacity: 1;
                transform: none;
            }
        }

        /* ================= ALERT ================= */

        .alert {
            padding: 14px 18px;
            border-radius: 14px;
            background: var(--bad-bg);
            color: var(--bad);
            border-left: 4px solid var(--bad);
            font-size: 13.5px;
        }

        /* ================= TOMBOL ================= */

        .btn-submit {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            width: 100%;
            padding: 18px;
            border: none;
            border-radius: 18px;
            background: linear-gradient(135deg, var(--lime) 0%, #8fcb45 100%);
            color: var(--lime-ink);
            font-size: 17px;
            font-weight: 800;
            cursor: pointer;
            box-shadow: 0 14px 28px rgba(143, 203, 69, 0.38);
            transition: 0.2s;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 18px 34px rgba(143, 203, 69, 0.45);
        }

        .btn-submit.is-loading {
            opacity: 0.6;
            pointer-events: none;
        }

        /* ================= RINGKASAN ================= */

        .summary {
            position: sticky;
            top: 20px;
            border-radius: 26px;
            padding: 30px;
            color: #fff;
            background: linear-gradient(150deg, var(--c1) 0%, var(--c2) 100%);
            box-shadow: 0 24px 50px rgba(0, 0, 0, 0.18);
            overflow: hidden;
        }

        .summary::after {
            content: "";
            position: absolute;
            right: -90px;
            bottom: -110px;
            width: 300px;
            height: 300px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.08);
            pointer-events: none;
        }

        .summary>* {
            position: relative;
            z-index: 1;
        }

        .sum-head {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .sum-thumb {
            position: relative;
            overflow: hidden;
            width: 56px;
            height: 56px;
            border-radius: 18px;
            display: grid;
            place-items: center;
            background: rgba(255, 255, 255, 0.2);
            border: 1.5px solid rgba(255, 255, 255, 0.4);
            flex-shrink: 0;
        }

        .sum-thumb svg {
            width: 28px;
            height: 28px;
            fill: none;
            stroke: #fff;
            stroke-width: 1.5;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .sum-thumb img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .sum-thumb.swap {
            animation: pop 0.7s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        .summary h2 {
            font-size: 22px;
            font-weight: 800;
        }

        .summary-sub {
            margin-top: 3px;
            color: rgba(255, 255, 255, 0.75);
            font-size: 13px;
        }

        .progress {
            margin: 20px 0 6px;
        }

        .progress-bar {
            height: 8px;
            border-radius: 99px;
            background: rgba(255, 255, 255, 0.25);
            overflow: hidden;
        }

        .progress-bar span {
            display: block;
            height: 100%;
            width: 0;
            border-radius: 99px;
            background: var(--lime);
            transition: width 0.4s ease;
        }

        .progress-text {
            margin-top: 8px;
            color: rgba(255, 255, 255, 0.78);
            font-size: 12.5px;
        }

        .summary-list {
            margin-top: 18px;
            padding-top: 6px;
            border-top: 1px dashed rgba(255, 255, 255, 0.35);
        }

        .summary-item {
            display: flex;
            justify-content: space-between;
            gap: 16px;
            padding: 11px 0;
            border-bottom: 1px dashed rgba(255, 255, 255, 0.2);
            font-size: 14px;
        }

        .summary-item span:first-child {
            color: rgba(255, 255, 255, 0.72);
            flex-shrink: 0;
        }

        .summary-item span:last-child {
            text-align: right;
            font-weight: 600;
            overflow-wrap: anywhere;
            font-variant-numeric: tabular-nums;
        }

        .summary-item .empty {
            color: rgba(255, 255, 255, 0.5);
            font-weight: 500;
        }

        .total {
            display: flex;
            justify-content: space-between;
            align-items: baseline;
            margin-top: 18px;
            padding: 18px 20px;
            border-radius: 18px;
            background: rgba(255, 255, 255, 0.16);
        }

        .total span:first-child {
            font-weight: 600;
            color: rgba(255, 255, 255, 0.85);
        }

        .total span:last-child {
            font-size: 28px;
            font-weight: 800;
            color: var(--lime);
            letter-spacing: -0.01em;
            font-variant-numeric: tabular-nums;
        }

        /* BAR MOBILE */

        .mobile-bar {
            display: none;
        }

        /* ================= RESPONSIVE ================= */

        @media (max-width: 960px) {
            .layout {
                grid-template-columns: 1fr;
            }

            .summary {
                position: relative;
                top: 0;
                order: -1;
            }

            .page-title {
                font-size: 30px;
            }
        }

        @media (max-width: 900px) {
            body {
                padding-bottom: 110px;
            }

            .summary {
                display: none;
            }

            .btn-submit.desktop {
                display: none;
            }

            .mobile-bar {
                position: fixed;
                left: 0;
                right: 0;
                bottom: 0;
                z-index: 40;
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 16px;
                padding: 14px 18px calc(14px + env(safe-area-inset-bottom, 0px));
                background: rgba(255, 255, 255, 0.96);
                backdrop-filter: blur(10px);
                border-top: 1px solid var(--line);
                box-shadow: 0 -10px 30px rgba(40, 90, 65, 0.1);
            }

            .mobile-bar small {
                display: block;
                color: var(--muted);
                font-size: 11.5px;
            }

            .mobile-bar b {
                font-size: 20px;
                font-weight: 800;
                color: var(--deep);
                font-variant-numeric: tabular-nums;
            }

            .mobile-bar .btn-submit {
                width: auto;
                padding: 14px 24px;
                border-radius: 14px;
                font-size: 15px;
                box-shadow: none;
            }
        }

        @media (max-width: 640px) {
            body {
                padding: 18px 14px 110px;
            }

            .section {
                padding: 20px 16px;
                border-radius: 18px;
            }

            .stage {
                grid-template-columns: 1fr;
                justify-items: center;
                text-align: center;
                padding: 24px 18px;
                gap: 16px;
            }

            .stage-tag {
                margin: 0 auto;
            }

            .stage-info h3 {
                font-size: 22px;
            }

            .opt-grid.two {
                grid-template-columns: 1fr;
            }

            .opt-grid.pay {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .page-title {
                font-size: 26px;
            }
        }

        @media (prefers-reduced-motion: reduce) {

            *,
            *::before,
            *::after {
                transition: none !important;
                animation: none !important;
                scroll-behavior: auto !important;
            }
        }
    </style>
</head>

<body>

    {{-- Kumpulan ikon (dipakai kartu, panggung, dan ringkasan) --}}
    <svg width="0" height="0" style="position:absolute" aria-hidden="true">
        <defs>
            <symbol id="i-drop" viewBox="0 0 24 24">
                <path d="M12 3c3.5 4 6 7 6 10a6 6 0 0 1-12 0c0-3 2.5-6 6-10z" />
                <path d="M9.5 14a2.5 2.5 0 0 0 2.5 2.5" />
            </symbol>
            <symbol id="i-shield" viewBox="0 0 24 24">
                <path d="M12 3l7 3v5c0 5-3 8-7 10-4-2-7-5-7-10V6l7-3z" />
                <path d="M9 12l2.2 2.2L15.5 10" />
            </symbol>
            <symbol id="i-sun" viewBox="0 0 24 24">
                <circle cx="12" cy="12" r="4" />
                <path d="M12 2v3M12 19v3M2 12h3M19 12h3M4.9 4.9l2.1 2.1M17 17l2.1 2.1M19.1 4.9L17 7M7 17l-2.1 2.1" />
            </symbol>
            <symbol id="i-wave" viewBox="0 0 24 24">
                <path d="M12 3c3 3.5 5 6.2 5 9a5 5 0 0 1-10 0c0-2.8 2-5.5 5-9z" />
                <path d="M3 19c1.5-1.2 3-1.2 4.5 0s3 1.2 4.5 0 3-1.2 4.5 0 3 1.2 4.5 0" />
            </symbol>
            <symbol id="i-clock" viewBox="0 0 24 24">
                <circle cx="12" cy="12" r="9" />
                <path d="M12 7v5l3.5 2" />
            </symbol>
            <symbol id="i-diamond" viewBox="0 0 24 24">
                <path d="M6 3h12l4 6-10 12L2 9l4-6z" />
                <path d="M2 9h20M9 3l-3 6 6 12 6-12-3-6" />
            </symbol>
        </defs>
    </svg>

    @php
    // Daftar treatment: harga, ikon, animasi, warna tema, dan deskripsi singkat (contoh, silakan ubah)
    $treatments = [
        'Deep Cleansing Facial' => [
            'price' => 250000, 'icon' => 'drop', 'anim' => 'bounce',
            'c1' => '#4a8f7b', 'c2' => '#2f6f68',
            'desc' => 'Membersihkan pori dan mengangkat kotoran hingga kulit terasa segar.',
        ],
        'Acne Facial' => [
            'price' => 280000, 'icon' => 'shield', 'anim' => 'pulse',
            'c1' => '#3d8f9a', 'c2' => '#2c6482',
            'desc' => 'Perawatan untuk kulit berjerawat agar tampak lebih bersih dan tenang.',
        ],
        'Brightening Facial ' => [
            'price' => 320000, 'icon' => 'sun', 'anim' => 'spin',
            'c1' => '#d9902f', 'c2' => '#b8662a',
            'desc' => 'Membantu kulit tampak lebih cerah, segar, dan bercahaya.',
        ],
        'Hydrafacial' => [
            'price' => 300000, 'icon' => 'wave', 'anim' => 'float',
            'c1' => '#3f8fd0', 'c2' => '#2f62b5',
            'desc' => 'Membersihkan sekaligus melembapkan kulit secara mendalam.',
        ],
        'Anti Aging Treatment' => [
            'price' => 350000, 'icon' => 'clock', 'anim' => 'tilt',
            'c1' => '#8a6fc9', 'c2' => '#5e49a8',
            'desc' => 'Merawat kulit agar tampak kencang dan lebih muda.',
        ],
        'Premium Glow Facial' => [
            'price' => 400000, 'icon' => 'diamond', 'anim' => 'shine',
            'c1' => '#d0708c', 'c2' => '#9c4670',
            'desc' => 'Perawatan lengkap premium untuk kulit glowing maksimal.',
        ],
    ];

    // Foto treatment (opsional): taruh di public/images/treatments/{nama-treatment}.jpg
    // Contoh: deep-cleansing-facial.jpg, acne-facial.jpg, hydrafacial.png
    $imageOf = function ($name) {
        $slug = \Illuminate\Support\Str::slug($name);

        foreach (['jpg', 'jpeg', 'png', 'webp'] as $ext) {
            $path = 'images/treatments/' . $slug . '.' . $ext;

            if (file_exists(public_path($path))) {
                return asset($path);
            }
        }

        return '';
    };
    @endphp

    <div class="container">

        <!-- ================= HEADER ================= -->
        <div class="topbar">
            <div class="logo">C</div>
            <span class="brand-name">CLAIRE</span>
        </div>

        <div class="page-head">
            <h1 class="page-title">Book Your Treatment</h1>
            <p class="page-sub">Pilih perawatan, atur jadwal, dan konfirmasi dalam beberapa langkah saja.</p>
        </div>

        <div class="layout">

            <!-- ================= FORM ================= -->
            <form id="bookingForm" class="booking-card" action="/booking/store" method="POST">

                @csrf

                @if($errors->any())
                <div class="alert">
                    @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                    @endforeach
                </div>
                @endif


                <!-- ================= TREATMENT ================= -->
                <section class="section">

                    <div class="section-head">
                        <span class="step">1</span>
                        <div>
                            <h2 class="section-title">Treatment Selection</h2>
                            <p class="section-hint">Pilih satu perawatan</p>
                        </div>
                    </div>

                    <!-- PANGGUNG ANIMASI -->
                    <div class="stage" id="stage" data-anim="bounce">

                        <span class="bubble b1"></span>
                        <span class="bubble b2"></span>
                        <span class="bubble b3"></span>
                        <span class="bubble b4"></span>
                        <span class="bubble b5"></span>

                        <div class="art" id="art">
                            <div class="ring"></div>
                            <div class="orbit"><i></i><i></i><i></i></div>
                            <span class="wave"></span>

                            <div class="glyph-wrap">
                                <svg class="glyph" viewBox="0 0 24 24" aria-hidden="true">
                                    <use id="stageUse" href="#i-drop"></use>
                                </svg>
                                <img id="stageImg" class="stage-img" alt="" hidden>
                            </div>
                        </div>

                        <div class="stage-info">
                            <span class="stage-tag" id="stageTag">Pilihanmu</span>
                            <h3 id="stageName">Deep Cleansing Facial</h3>
                            <p id="stageDesc"></p>
                            <span class="stage-price" id="stagePrice" data-v="0">Rp0</span>
                        </div>

                    </div>

                    <div class="opt-grid two" id="treatment">

                        @foreach($treatments as $name => $t)
                        @php $img = $imageOf($name); @endphp
                        <label class="opt">
                            <input
                                type="radio"
                                name="treatment"
                                value="{{ $name }}"
                                data-price="{{ $t['price'] }}"
                                data-icon="{{ $t['icon'] }}"
                                data-anim="{{ $t['anim'] }}"
                                data-c1="{{ $t['c1'] }}"
                                data-c2="{{ $t['c2'] }}"
                                data-desc="{{ $t['desc'] }}"
                                data-img="{{ $img }}"
                                {{ $loop->first ? 'checked' : '' }}>

                            <span class="body">
                                <span class="icon">
                                    @if($img)
                                    <img src="{{ $img }}" alt="{{ $name }}" onerror="this.remove()">
                                    @endif
                                    <svg class="ic" viewBox="0 0 24 24">
                                        <use href="#i-{{ $t['icon'] }}"></use>
                                    </svg>
                                </span>

                                <span class="text">
                                    <b>{{ $name }}</b>
                                    <span class="treatment-price">Rp{{ number_format($t['price'], 0, ',', '.') }}</span>
                                </span>

                                <span class="tick"></span>
                            </span>
                        </label>
                        @endforeach

                    </div>

                </section>


                <!-- ================= PERSONAL INFO ================= -->
                <section class="section">

                    <div class="section-head">
                        <span class="step">2</span>
                        <div>
                            <h2 class="section-title">Personal Information</h2>
                            <p class="section-hint">Data untuk konfirmasi booking</p>
                        </div>
                    </div>

                    <div class="form-group">
                        <span class="field-label">Gender</span>

                        <div class="opt-grid two">

                            <label class="opt">
                                <input type="radio" name="gender" value="Male" required>
                                <span class="body">
                                    <span class="icon">
                                        <svg class="ic" viewBox="0 0 24 24">
                                            <circle cx="12" cy="8" r="4" />
                                            <path d="M4 21a8 8 0 0 1 16 0" />
                                        </svg>
                                    </span>
                                    <span class="text"><b>Male</b></span>
                                    <span class="tick"></span>
                                </span>
                            </label>

                            <label class="opt">
                                <input type="radio" name="gender" value="Female">
                                <span class="body">
                                    <span class="icon">
                                        <svg class="ic" viewBox="0 0 24 24">
                                            <circle cx="12" cy="8" r="4" />
                                            <path d="M4 21a8 8 0 0 1 16 0" />
                                        </svg>
                                    </span>
                                    <span class="text"><b>Female</b></span>
                                    <span class="tick"></span>
                                </span>
                            </label>

                        </div>
                    </div>

                    <div class="form-group">
                        <label class="field-label" for="phone">Phone Number</label>
                        <input type="text" id="phone" name="phone" inputmode="tel" autocomplete="tel" placeholder="08xx xxxx xxxx" required>
                    </div>

                </section>


                <!-- ================= SCHEDULE ================= -->
                <section class="section">

                    <div class="section-head">
                        <span class="step">3</span>
                        <div>
                            <h2 class="section-title">Schedule</h2>
                            <p class="section-hint">Pilih tanggal, lalu jam treatment</p>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="field-label" for="booking_date">Date</label>
                        <input type="date" name="booking_date" id="booking_date" required>
                    </div>

                    <div class="form-group" id="booking_time">
                        <span class="field-label">Booking Time</span>

                        <div class="time-grid">
                            @foreach(range(7, 20) as $hour)
                            @php $jam = sprintf('%02d:00', $hour); @endphp
                            <label class="chip">
                                <input type="radio" name="booking_time" value="{{ $jam }}" required>
                                <span>{{ $jam }}</span>
                            </label>
                            @endforeach
                        </div>

                        <small class="helper" id="timeMessage"></small>
                    </div>

                </section>


                <!-- ================= LOCATION ================= -->
                <section class="section">

                    <div class="section-head">
                        <span class="step">4</span>
                        <div>
                            <h2 class="section-title">Treatment Location</h2>
                            <p class="section-hint">Datang ke klinik atau kami datang ke rumah</p>
                        </div>
                    </div>

                    <div class="opt-grid two">

                        <label class="opt">
                            <input type="radio" name="place" value="clinic" checked>
                            <span class="body">
                                <span class="icon">
                                    <svg class="ic" viewBox="0 0 24 24">
                                        <path d="M4 21V7l8-4 8 4v14" />
                                        <path d="M9 21v-6h6v6M12 8v3M10.5 9.5h3" />
                                    </svg>
                                </span>
                                <span class="text"><b>At Clinic</b></span>
                                <span class="tick"></span>
                            </span>
                        </label>

                        <label class="opt">
                            <input type="radio" name="place" value="home">
                            <span class="body">
                                <span class="icon">
                                    <svg class="ic" viewBox="0 0 24 24">
                                        <path d="M3 11l9-8 9 8" />
                                        <path d="M5 10v11h14V10M10 21v-6h4v6" />
                                    </svg>
                                </span>
                                <span class="text"><b>At Home</b></span>
                                <span class="tick"></span>
                            </span>
                        </label>

                    </div>

                    <div id="addressBox" class="hidden">

                        <div class="form-group">
                            <label class="field-label" for="address">Home Address</label>
                            <textarea id="address" name="address" placeholder="Nama jalan, nomor rumah, kecamatan, kota"></textarea>
                        </div>

                    </div>

                </section>


                <!-- ================= PAYMENT ================= -->
                <section class="section">

                    <div class="section-head">
                        <span class="step">5</span>
                        <div>
                            <h2 class="section-title">Payment Method</h2>
                            <p class="section-hint">Pilih cara pembayaran</p>
                        </div>
                    </div>

                    <div class="opt-grid two pay">

                        <label class="opt">
                            <input type="radio" name="payment_method" value="Bank Transfer" checked>
                            <span class="body">
                                <span class="icon">
                                    <svg class="ic" viewBox="0 0 24 24">
                                        <path d="M3 10l9-6 9 6M5 10v8M9.5 10v8M14.5 10v8M19 10v8M3 21h18" />
                                    </svg>
                                </span>
                                <span class="text"><b>Bank Transfer</b></span>
                                <span class="tick"></span>
                            </span>
                        </label>

                        <label class="opt">
                            <input type="radio" name="payment_method" value="E-Wallet">
                            <span class="body">
                                <span class="icon">
                                    <svg class="ic" viewBox="0 0 24 24">
                                        <rect x="3" y="6" width="18" height="14" rx="3" />
                                        <path d="M3 10h18M16 15h2" />
                                    </svg>
                                </span>
                                <span class="text"><b>E-Wallet</b></span>
                                <span class="tick"></span>
                            </span>
                        </label>

                        <label class="opt">
                            <input type="radio" name="payment_method" value="QRIS">
                            <span class="body">
                                <span class="icon">
                                    <svg class="ic" viewBox="0 0 24 24">
                                        <rect x="3" y="3" width="7" height="7" rx="1" />
                                        <rect x="14" y="3" width="7" height="7" rx="1" />
                                        <rect x="3" y="14" width="7" height="7" rx="1" />
                                        <path d="M14 14h3v3h-3zM20 14v1M14 20h3M20 18v3" />
                                    </svg>
                                </span>
                                <span class="text"><b>QRIS</b></span>
                                <span class="tick"></span>
                            </span>
                        </label>

                        <label class="opt">
                            <input type="radio" name="payment_method" value="Cash">
                            <span class="body">
                                <span class="icon">
                                    <svg class="ic" viewBox="0 0 24 24">
                                        <rect x="2" y="6" width="20" height="12" rx="2" />
                                        <circle cx="12" cy="12" r="3" />
                                    </svg>
                                </span>
                                <span class="text"><b>Cash</b></span>
                                <span class="tick"></span>
                            </span>
                        </label>

                    </div>

                </section>


                <!-- ================= NOTES ================= -->
                <section class="section">

                    <div class="section-head">
                        <span class="step">6</span>
                        <div>
                            <h2 class="section-title">Additional Notes</h2>
                            <p class="section-hint">Opsional</p>
                        </div>
                    </div>

                    <textarea name="notes" placeholder="Allergy, skin condition, etc"></textarea>

                </section>

                <button type="submit" class="btn-submit desktop">
                    Confirm Booking
                    <svg class="ic" viewBox="0 0 24 24">
                        <path d="M5 12h14M13 5l7 7-7 7" />
                    </svg>
                </button>

            </form>


            <!-- ================= SUMMARY ================= -->
            <aside class="summary">

                <div class="sum-head">
                    <div class="sum-thumb" id="sumThumb">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <use id="sumUse" href="#i-drop"></use>
                        </svg>
                        <img id="sumImg" alt="" hidden>
                    </div>

                    <div>
                        <h2>Booking Summary</h2>
                        <p class="summary-sub">Ringkasan diperbarui otomatis</p>
                    </div>
                </div>

                <div class="progress">
                    <div class="progress-bar"><span id="progressFill"></span></div>
                    <p class="progress-text" id="progressText">0 dari 4 data wajib terisi</p>
                </div>

                <div class="summary-list">

                    <div class="summary-item">
                        <span>Treatment</span>
                        <span id="sumTreatment">-</span>
                    </div>

                    <div class="summary-item">
                        <span>Date</span>
                        <span id="sumDate" class="empty">Belum dipilih</span>
                    </div>

                    <div class="summary-item">
                        <span>Time</span>
                        <span id="sumTime" class="empty">Belum dipilih</span>
                    </div>

                    <div class="summary-item">
                        <span>Location</span>
                        <span id="sumPlace">At Clinic</span>
                    </div>

                    <div class="summary-item">
                        <span>Payment</span>
                        <span id="sumPayment">Bank Transfer</span>
                    </div>

                    <div class="summary-item">
                        <span>Harga Treatment</span>
                        <span id="selectedTreatment" data-v="0">Rp0</span>
                    </div>

                    <div class="summary-item">
                        <span>Service Fee</span>
                        <span>Rp10.000</span>
                    </div>

                </div>

                <div class="total">
                    <span>Total</span>
                    <span id="totalPrice" data-v="0">Rp0</span>
                </div>

            </aside>

        </div>

    </div>


    <!-- BAR TOTAL (HP) -->
    <div class="mobile-bar">
        <div>
            <small>Total</small>
            <b id="totalPriceMobile" data-v="0">Rp0</b>
        </div>

        <button type="submit" form="bookingForm" class="btn-submit">Confirm Booking</button>
    </div>


    <!-- ================= SCRIPT ================= -->
    <script>
        const serviceFee = 10000;

        const bookingForm = document.getElementById("bookingForm");
        const tanggalBooking = document.getElementById("booking_date");
        const timeMessage = document.getElementById("timeMessage");
        const addressBox = document.getElementById("addressBox");
        const addressInput = document.querySelector('textarea[name="address"]');
        const phoneInput = document.querySelector('input[name="phone"]');

        const reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

        function rupiah(angka) {
            return "Rp" + angka.toLocaleString("id-ID");
        }

        function checkedValue(name) {
            const el = document.querySelector('input[name="' + name + '"]:checked');
            return el ? el.value : "";
        }

        function setText(id, text, kosong) {
            const el = document.getElementById(id);
            if (!el) return;

            el.textContent = text;
            el.classList.toggle("empty", !!kosong);
        }

        // Angka harga berhitung naik/turun dengan halus
        function setMoney(id, target) {
            const el = document.getElementById(id);
            if (!el) return;

            const from = parseFloat(el.dataset.v || "0");

            if (from === target) {
                el.textContent = rupiah(target);
                return;
            }

            el.dataset.v = target;

            if (reduceMotion) {
                el.textContent = rupiah(target);
                return;
            }

            const mulai = performance.now();
            const durasi = 550;

            cancelAnimationFrame(el._raf);

            function langkah(sekarang) {
                const t = Math.min((sekarang - mulai) / durasi, 1);
                const ease = 1 - Math.pow(1 - t, 3);
                const nilai = Math.round((from + (target - from) * ease) / 1000) * 1000;

                el.textContent = rupiah(t === 1 ? target : nilai);

                if (t < 1) {
                    el._raf = requestAnimationFrame(langkah);
                }
            }

            el._raf = requestAnimationFrame(langkah);
        }

        function restart(el, className) {
            el.classList.remove(className);
            void el.offsetWidth; // paksa animasi mulai ulang
            el.classList.add(className);
        }


        // ================= PANGGUNG TREATMENT =================

        const stage = document.getElementById("stage");
        const art = document.getElementById("art");
        const stageUse = document.getElementById("stageUse");
        const stageImg = document.getElementById("stageImg");
        const sumUse = document.getElementById("sumUse");
        const sumImg = document.getElementById("sumImg");
        const sumThumb = document.getElementById("sumThumb");

        // Percikan yang menyebar saat treatment diganti
        function burst() {
            if (reduceMotion) return;

            const jumlah = 14;

            for (let i = 0; i < jumlah; i++) {
                const spark = document.createElement("span");
                spark.className = "spark" + (i % 3 === 0 ? " star" : "");

                const sudut = (Math.PI * 2 * i) / jumlah + Math.random() * 0.4;
                const jarak = 70 + Math.random() * 45;
                const ukuran = 0.5 + Math.random() * 0.9;

                art.appendChild(spark);

                spark.animate(
                    [{
                            transform: "translate(0,0) scale(" + ukuran + ")",
                            opacity: 1
                        },
                        {
                            transform: "translate(" + Math.cos(sudut) * jarak + "px," + Math.sin(sudut) * jarak + "px) scale(0)",
                            opacity: 0
                        }
                    ], {
                        duration: 750 + Math.random() * 250,
                        easing: "cubic-bezier(.2,.8,.3,1)",
                        fill: "forwards"
                    }
                ).onfinish = () => spark.remove();
            }
        }

        function applyTreatment(radio, animate) {
            const price = parseInt(radio.dataset.price, 10) || 0;
            const icon = "#i-" + radio.dataset.icon;
            const img = radio.dataset.img || "";

            // Warna tema (berubah halus lewat transition di :root)
            document.documentElement.style.setProperty("--c1", radio.dataset.c1);
            document.documentElement.style.setProperty("--c2", radio.dataset.c2);

            // Ikon / foto
            stageUse.setAttribute("href", icon);
            sumUse.setAttribute("href", icon);

            [
                [stageImg, true],
                [sumImg, false]
            ].forEach(([el]) => {
                if (img) {
                    el.src = img;
                    el.hidden = false;
                    el.onerror = () => {
                        el.hidden = true;
                    };
                } else {
                    el.hidden = true;
                    el.removeAttribute("src");
                }
            });

            // Teks
            stage.dataset.anim = radio.dataset.anim;
            document.getElementById("stageName").textContent = radio.value;
            document.getElementById("stageDesc").textContent = radio.dataset.desc || "";
            document.getElementById("stageTag").textContent = animate ? "Treatment dipilih" : "Pilihanmu";
            setMoney("stagePrice", price);

            if (animate) {
                restart(stage, "swap");
                restart(sumThumb, "swap");
                burst();
            }
        }

        document.querySelectorAll('input[name="treatment"]').forEach((radio) => {
            radio.addEventListener("change", () => {
                if (radio.checked) {
                    applyTreatment(radio, true);
                }
            });
        });


        // ================= TREATMENT PRICE & RINGKASAN =================

        function updateSummary() {
            const treatment = document.querySelector('input[name="treatment"]:checked');
            const price = treatment ? parseInt(treatment.dataset.price, 10) || 0 : 0;

            setText("sumTreatment", treatment ? treatment.value : "-");
            setMoney("selectedTreatment", price);
            setMoney("totalPrice", price + serviceFee);
            setMoney("totalPriceMobile", price + serviceFee);

            // Tanggal
            if (tanggalBooking && tanggalBooking.value) {
                const tgl = new Date(tanggalBooking.value + "T00:00").toLocaleDateString("id-ID", {
                    weekday: "long",
                    day: "numeric",
                    month: "long",
                    year: "numeric"
                });

                setText("sumDate", tgl, false);
            } else {
                setText("sumDate", "Belum dipilih", true);
            }

            // Jam
            const jam = checkedValue("booking_time");
            setText("sumTime", jam ? jam + " WIB" : "Belum dipilih", !jam);

            // Lokasi & pembayaran
            setText("sumPlace", checkedValue("place") === "home" ? "At Home" : "At Clinic");
            setText("sumPayment", checkedValue("payment_method") || "-");

            updateProgress();
        }


        // ================= PROGRESS DATA WAJIB =================

        function updateProgress() {
            const isHome = checkedValue("place") === "home";

            const wajib = [
                !!checkedValue("gender"),
                !!(phoneInput && phoneInput.value.trim()),
                !!(tanggalBooking && tanggalBooking.value),
                !!checkedValue("booking_time")
            ];

            if (isHome) {
                wajib.push(!!(addressInput && addressInput.value.trim()));
            }

            const terisi = wajib.filter(Boolean).length;

            document.getElementById("progressFill").style.width =
                (terisi / wajib.length * 100) + "%";

            document.getElementById("progressText").textContent =
                terisi + " dari " + wajib.length + " data wajib terisi";
        }

        bookingForm.addEventListener("input", updateSummary);
        bookingForm.addEventListener("change", updateSummary);


        // ================= ADDRESS TOGGLE =================

        document.querySelectorAll('input[name="place"]').forEach((radio) => {
            radio.addEventListener("change", () => {
                const isHome = radio.checked && radio.value === "home";

                if (radio.checked) {
                    addressBox.classList.toggle("hidden", !isHome);

                    if (addressInput) {
                        addressInput.required = isHome;

                        if (!isHome) {
                            addressInput.value = "";
                        }
                    }

                    updateSummary();
                }
            });
        });


        // ================= DATE VALIDATION =================

        function getLocalDate() {
            const now = new Date();

            const year = now.getFullYear();
            const month = String(now.getMonth() + 1).padStart(2, "0");
            const day = String(now.getDate()).padStart(2, "0");

            return `${year}-${month}-${day}`;
        }

        // Tanggal sebelum hari ini tidak dapat dipilih
        function setTanggalMinimum() {
            tanggalBooking.min = getLocalDate();

            // Jika tanggal yang sudah dipilih menjadi tanggal lampau,
            // kosongkan pilihan tanggal dan jam.
            if (tanggalBooking.value && tanggalBooking.value < getLocalDate()) {
                tanggalBooking.value = "";

                const terpilih = document.querySelector('input[name="booking_time"]:checked');
                if (terpilih) terpilih.checked = false;
            }
        }


        // ================= TIME VALIDATION =================

        function updateAvailableTimes() {
            const now = new Date();

            const hariIni = getLocalDate();
            const tanggalDipilih = tanggalBooking.value;

            const jamSekarang = now.getHours() * 60 + now.getMinutes();

            document.querySelectorAll('input[name="booking_time"]').forEach((option) => {
                const [hour, minute] = option.value.split(":").map(Number);

                const waktuBooking = hour * 60 + minute;

                const sudahLewat =
                    tanggalDipilih === hariIni &&
                    waktuBooking <= jamSekarang;

                option.disabled = sudahLewat;

                // Jika jam yang terpilih sudah berlalu, kosongkan
                if (sudahLewat && option.checked) {
                    option.checked = false;
                }
            });

            if (tanggalDipilih === hariIni) {
                timeMessage.textContent =
                    "Jam yang sudah berlalu tidak dapat dipilih.";
            } else {
                timeMessage.textContent =
                    "Silakan pilih jam treatment yang tersedia.";
            }

            updateSummary();
        }


        // Jalankan validasi ketika tanggal berubah
        tanggalBooking.addEventListener("change", () => {
            const terpilih = document.querySelector('input[name="booking_time"]:checked');
            if (terpilih) terpilih.checked = false;

            updateAvailableTimes();
        });

        // Atur tanggal minimum ketika halaman dibuka
        setTanggalMinimum();

        // Periksa jam ketika halaman dibuka
        updateAvailableTimes();

        // Perbarui tanggal dan jam setiap menit
        setInterval(() => {
            setTanggalMinimum();
            updateAvailableTimes();
        }, 60000);


        // ================= FORM SUBMIT VALIDATION =================

        bookingForm.addEventListener("submit", function(event) {
            const hariIni = getLocalDate();

            if (!tanggalBooking.value || tanggalBooking.value < hariIni) {
                event.preventDefault();
                alert("Tanggal booking tidak valid. Silakan pilih tanggal hari ini atau setelahnya.");
                return;
            }

            const now = new Date();

            if (tanggalBooking.value === hariIni) {
                const jamTerpilih = checkedValue("booking_time");
                const [hour, minute] = jamTerpilih.split(":").map(Number);

                const waktuBooking = hour * 60 + minute;
                const jamSekarang = now.getHours() * 60 + now.getMinutes();

                if (!jamTerpilih || waktuBooking <= jamSekarang) {
                    event.preventDefault();
                    alert("Jam booking sudah berlalu. Silakan pilih jam lain.");
                    return;
                }
            }

            // Cegah klik ganda setelah validasi lolos
            document.querySelectorAll(".btn-submit").forEach((btn) => {
                setTimeout(() => btn.classList.add("is-loading"), 0);
            });
        });


        // ================= TAMPILAN AWAL =================

        applyTreatment(document.querySelector('input[name="treatment"]:checked'), false);
        updateSummary();
    </script>

</body>

</html>