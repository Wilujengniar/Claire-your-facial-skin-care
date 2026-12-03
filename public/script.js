document.addEventListener("DOMContentLoaded", () => {
    const hamburger = document.getElementById("hamburger");
    const navbar = document.getElementById("navbar");
    const header = document.querySelector("header");
    const prefersReducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

    const closeMobileNav = () => {
        if (!navbar || !hamburger) return;

        navbar.classList.remove("active");
        hamburger.innerHTML = "☰";
    };

    if (hamburger && navbar) {
        hamburger.addEventListener("click", () => {
            // Toggle class 'active' pada navbar
            navbar.classList.toggle("active");

            // Opsional: Animasi icon hamburger menjadi 'X'
            if (navbar.classList.contains("active")) {
                hamburger.innerHTML = "✕"; // Ganti icon jadi silang
            } else {
                hamburger.innerHTML = "☰"; // Kembali ke menu bar
            }
        });

        // Smooth scroll untuk link navbar internal, sekaligus tutup menu mobile.
        navbar.querySelectorAll('a[href^="#"]').forEach((link) => {
            link.addEventListener("click", (event) => {
                const href = link.getAttribute("href");

                if (!href) return;

                const scrollBehavior = prefersReducedMotion ? "auto" : "smooth";

                if (href === "#") {
                    event.preventDefault();

                    window.scrollTo({
                        top: 0,
                        behavior: scrollBehavior
                    });

                    window.history.pushState(null, "", window.location.pathname + window.location.search);
                    closeMobileNav();
                    return;
                }

                const targetId = href.slice(1);
                const target = document.getElementById(targetId);

                if (!target) return;

                event.preventDefault();

                const headerOffset = header ? header.offsetHeight + 14 : 14;
                const targetTop = target.getBoundingClientRect().top + window.pageYOffset - headerOffset;

                window.scrollTo({
                    top: targetTop,
                    behavior: scrollBehavior
                });

                window.history.pushState(null, "", href);
                closeMobileNav();
            });
        });
    }
});

// Aktifkan observer untuk animasi Flow In/Out
const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('active');
      } else {
        entry.target.classList.remove('active');
      }
    });
  }, { threshold: 0.1 });

  document.querySelectorAll('.reveal').forEach(el => observer.observe(el));

  // Logika untuk Dot Pagination
  const grid = document.getElementById('reviewGrid');
  const dots = document.querySelectorAll('.dot');

  if (grid) {
      grid.addEventListener('scroll', () => {
          const scrollIndex = Math.round(grid.scrollLeft / (grid.clientWidth / 1.5));
          dots.forEach((dot, idx) => {
              dot.classList.toggle('active', idx === Math.min(scrollIndex, dots.length - 1));
          });
      });
  }

  // jam
  document.addEventListener("DOMContentLoaded", () => {
    // Ambil elemen angka
    const minutesElement = document.getElementById("minutes");
    const secondsElement = document.getElementById("seconds");

    if (!minutesElement || !secondsElement) return;

    // Ambil nilai awal dari HTML dan ubah jadi angka
    let minutes = parseInt(minutesElement.innerText);
    let seconds = parseInt(secondsElement.innerText);

    // Jalankan fungsi setiap 1 detik (1000ms)
    const countdownInterval = setInterval(() => {
        if (seconds > 0) {
            // Kurangi detik
            seconds--;
        } else {
            // Jika detik habis (00), cek menit
            if (minutes > 0) {
                minutes--;
                seconds = 59; // Reset detik ke 59
            } else {
                // Jika menit dan detik sudah 0 semua
                clearInterval(countdownInterval);
                // Promo habis; tidak pakai alert() agar tidak memblokir UI.
            }
        }

        // Tampilkan kembali ke HTML dengan format 2 digit (misal: 09, 08)
        minutesElement.innerText = minutes < 10 ? "0" + minutes : minutes;
        secondsElement.innerText = seconds < 10 ? "0" + seconds : seconds;

    }, 1000);
});


// Fungsi untuk membuka pop-up modal
function openModal(treatmentId) {
    const modal = document.getElementById('modal-' + treatmentId);
    if (modal) {
        modal.classList.remove('hidden'); // Menghilangkan class 'hidden' dari Tailwind
        document.body.style.overflow = 'hidden'; // Mengunci scroll halaman utama saat pop-up aktif
    }
}

// Fungsi untuk menutup pop-up modal
function closeModal(treatmentId) {
    const modal = document.getElementById('modal-' + treatmentId);
    if (modal) {
        modal.classList.add('hidden'); // Menambahkan kembali class 'hidden'
        document.body.style.overflow = ''; // Mengaktifkan kembali scroll halaman utama
    }
}

// Fungsi tambahan: Menutup pop-up jika user mengklik area luar kotak (area gelap/backdrop)
window.onclick = function(event) {
    if (event.target.id && event.target.id.startsWith('modal-')) {
        event.target.classList.add('hidden');
        document.body.style.overflow = '';
    }
}




const notifBtn = document.getElementById("notifBtn");
const notifPanel = document.getElementById("notifPanel");
const closeNotif = document.getElementById("closeNotif");

if (notifBtn && notifPanel) {
    const setNotifState = (isOpen) => {
        notifPanel.classList.toggle("active", isOpen);
        notifPanel.setAttribute("aria-hidden", String(!isOpen));
        notifBtn.setAttribute("aria-expanded", String(isOpen));
        notifBtn.classList.toggle("active", isOpen);
    };

    const closeNotifPanel = () => setNotifState(false);

    // open / toggle
    notifBtn.addEventListener("click", (event) => {
        event.stopPropagation();
        setNotifState(!notifPanel.classList.contains("active"));
    });

    // klik luar untuk close
    document.addEventListener("click", (event) => {
        if (
            notifPanel.classList.contains("active") &&
            !notifPanel.contains(event.target) &&
            !notifBtn.contains(event.target)
        ) {
            closeNotifPanel();
        }
    });

    // close dengan Escape
    document.addEventListener("keydown", (event) => {
        if (event.key === "Escape" && notifPanel.classList.contains("active")) {
            closeNotifPanel();
            notifBtn.focus();
        }
    });

    // close button
    if (closeNotif) {
        closeNotif.addEventListener("click", closeNotifPanel);
    }
}

/* pilihan menu icon saat mode hp */

function toggleFab(){

    const fabContainer = document.querySelector('.fab-container');
    if (fabContainer) {
        fabContainer.classList.toggle('active');
    }

}

/* pilihan menu icon saat mode hp */



    const tanggalBooking = document.getElementById('booking_date');

    if (tanggalBooking) {
        const hariIni = new Date();
        const tahun = hariIni.getFullYear();
        const bulan = String(hariIni.getMonth() + 1).padStart(2, '0');
        const tanggal = String(hariIni.getDate()).padStart(2, '0');

        tanggalBooking.min = `${tahun}-${bulan}-${tanggal}`;
    }
