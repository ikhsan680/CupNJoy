// Navbar sticky dan background berubah saat scroll
const header = document.querySelector('header');
const navLinks = document.querySelectorAll('nav ul li a');

window.addEventListener('scroll', () => {
  if(window.scrollY > 50){
    header.classList.add('scrolled');
  } else {
    header.classList.remove('scrolled');
  }

  // Highlight link saat scroll ke section
  const fromTop = window.scrollY + 100; // offset tinggi header
  navLinks.forEach(link => {
    const href = link.getAttribute('href');
    // Hanya proses anchor (href diawali #)
    if (!href || !href.startsWith('#')) return;
    const section = document.querySelector(href);
    if (!section) return; // Cegah error jika section null
    if(
      section.offsetTop <= fromTop &&
      section.offsetTop + section.offsetHeight > fromTop
    ) {
      link.classList.add('active');
    } else {
      link.classList.remove('active');
    }
  });
});

// Smooth scroll
const smoothLinks = document.querySelectorAll('nav a[href^="#"], .btn[href^="#"]');
smoothLinks.forEach(link => {
  link.addEventListener('click', function(e) {
    e.preventDefault();
    const targetId = this.getAttribute('href');
    const targetElement = document.querySelector(targetId);
    if (!targetElement) return; // Aman jika target tidak ada
    const headerOffset = 38; 
    const elementPosition = targetElement.getBoundingClientRect().top;
    const offsetPosition = elementPosition + window.pageYOffset - headerOffset;

    window.scrollTo({
      top: offsetPosition,
      behavior: 'smooth'
    });
  });
});

// Hamburger toggle
const hamburger = document.getElementById('hamburger');
const navMenu = document.getElementById('nav-menu');
if (hamburger && navMenu) {
  hamburger.addEventListener('click', () => {
    navMenu.classList.toggle('active');
  });
}

// Klik link navbar mobile
navLinks.forEach(link => {
  link.addEventListener('click', function() {
    if (navMenu) navMenu.classList.remove('active');
    navLinks.forEach(l => l.classList.remove('active'));
    this.classList.add('active');
  });
});

// Semua section langsung tampil tanpa animasi scroll
const sections = document.querySelectorAll("section");
sections.forEach(section => section.classList.add("show"));

// Animasi kartu menu (delay 200ms per kartu)
const menuCards = document.querySelectorAll(".menu-card");
if ('IntersectionObserver' in window) {
  const cardObserver = new IntersectionObserver((entries) => {
    entries.forEach((entry, index) => {
      if (entry.isIntersecting) {
        setTimeout(() => {
          entry.target.classList.add("show");
        }, index * 200);
      } else {
        entry.target.classList.remove("show");
      }
    });
  }, { threshold: 0.2 });
  menuCards.forEach(card => cardObserver.observe(card));
} else {
  // Fallback: langsung tampil jika browser jadul
  menuCards.forEach(card => card.classList.add("show"));
}

// Tombol plus/minus qty box
document.querySelectorAll(".qty-box").forEach(function(qtyBox) {
  const input = qtyBox.querySelector("input");
  const plusBtn = qtyBox.querySelector(".plus");
  const minusBtn = qtyBox.querySelector(".minus");

  plusBtn.addEventListener("click", function() {
    input.value = parseInt(input.value) + 1;
  });
  minusBtn.addEventListener("click", function() {
    if (parseInt(input.value) > 0) {
      input.value = parseInt(input.value) - 1;
    }
  });
});

// Pesan section animasi
const pesanSection = document.querySelector("#pesan .form-wrapper");
if (pesanSection && 'IntersectionObserver' in window) {
  const observerPesan = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add("show");
      }
    });
  }, { threshold: 0.2 });
  observerPesan.observe(pesanSection);
}

function toggleRules() {
  const content = document.getElementById("rules-content");
  const btn = document.querySelector(".toggle-btn");
  if (!content || !btn) return;
  content.classList.toggle("open");
  btn.textContent = content.classList.contains("open")
    ? "Tutup Rules Pemesanan ▲"
    : "Lihat Rules Pemesanan ▼";
}

// Validasi checkbox rules & menu sebelum submit form order
document.addEventListener("DOMContentLoaded", function() {
  const form = document.querySelector(".order-form");
  if (!form) return; // Tidak ada form, skip

  const agreeCheckbox = document.getElementById("agree-rules");
  const pesanButton = form.querySelector(".btn-submit");
  let modal = null;

  form.addEventListener("submit", function(e) {
    // Validasi rules (checkbox)
    if (agreeCheckbox && !agreeCheckbox.checked) {
      e.preventDefault();
      showCustomAlert();
      return false;
    }
    // Validasi minimal satu menu dipilih
    const jumlahThai = parseInt(form.querySelector('input[name="menu[thai_tea][jumlah]"]').value, 10) || 0;
    const jumlahSalad = parseInt(form.querySelector('input[name="menu[salad][jumlah]"]').value, 10) || 0;
    if ((jumlahThai + jumlahSalad) === 0) {
      e.preventDefault();
      alert("Pilih minimal 1 menu!");
      return false;
    }
  });

  function showCustomAlert() {
    if (!modal) {
      modal = document.createElement("div");
      modal.style.position = "fixed";
      modal.style.left = 0;
      modal.style.top = 0;
      modal.style.width = "100vw";
      modal.style.height = "100vh";
      modal.style.background = "rgba(0,0,0,0.25)";
      modal.style.display = "flex";
      modal.style.alignItems = "center";
      modal.style.justifyContent = "center";
      modal.style.zIndex = 9999;

      const box = document.createElement("div");
      box.style.background = "#fff";
      box.style.borderRadius = "14px";
      box.style.padding = "30px 26px";
      box.style.boxShadow = "0 8px 32px #0003";
      box.style.maxWidth = "340px";
      box.style.textAlign = "center";
      box.innerHTML = `
        <h3 style="color:#ff6600; margin-top:0">Baca terlebih dahulu rules pemesanan!</h3>
        <button id="baca-rules-btn" style="margin-top:18px; background:#ff6600; color:#fff; border:none; padding:10px 20px; font-size:15px; border-radius:7px; cursor:pointer;">Baca Rules</button>
      `;
      modal.appendChild(box);
      document.body.appendChild(modal);

      // Tombol "Baca Rules"
      box.querySelector("#baca-rules-btn").onclick = function() {
        modal.style.display = "none";
        const rulesSection = document.querySelector(".rules-section");
        if (rulesSection) {
          rulesSection.scrollIntoView({ behavior: "smooth", block: "center" });
          rulesSection.style.boxShadow = '0 0 20px 4px #ffb97b';
          setTimeout(() => rulesSection.style.boxShadow = '', 1200);
        }
      };

      // Tutup modal jika klik di luar box
      modal.addEventListener("click", function(e) {
        if (e.target === modal) modal.style.display = "none";
      });
    } else {
      modal.style.display = "flex";
    }
  }

  // Toggle lokasi & required dinamis pada sekolah_luar
  function toggleLokasi() {
    const lokasi = form.querySelector('input[name="lokasi"]:checked').value;
    const sekolahDalam = document.getElementById('input-sekolah-dalam');
    const sekolahLuar = document.getElementById('input-sekolah-luar');
    const inputLuar = sekolahLuar ? sekolahLuar.querySelector('input[name="sekolah_luar"]') : null;
    if (sekolahDalam) sekolahDalam.style.display = lokasi === 'dalam_sekolah' ? 'block' : 'none';
    if (sekolahLuar) sekolahLuar.style.display = lokasi === 'luar_sekolah' ? 'block' : 'none';
    // Atur required dinamis
    if (inputLuar) {
      if (lokasi === 'luar_sekolah') {
        inputLuar.setAttribute('required', 'required');
      } else {
        inputLuar.removeAttribute('required');
      }
    }
  }
  // Panggil saat load & saat radio berubah
  toggleLokasi();
  form.querySelectorAll('input[name="lokasi"]').forEach(radio => {
    radio.addEventListener('change', toggleLokasi);
  });
});
document.getElementById('open-setting-modal').onclick = function() {
  document.getElementById('setting-modal').classList.add('show');
}
document.getElementById('close-setting-modal').onclick = function() {
  document.getElementById('setting-modal').classList.remove('show');
}
// Tutup modal jika klik luar konten modal
document.getElementById('setting-modal').onclick = function(e) {
  if (e.target === this) this.classList.remove('show');
}
function togglePassword(inputId, iconElement) {
  const input = document.getElementById(inputId);
  const icon = iconElement.querySelector("i");

  if (input.type === "password") {
    input.type = "text";
    icon.classList.remove("fa-eye");
    icon.classList.add("fa-eye-slash"); // mata tertutup
  } else {
    input.type = "password";
    icon.classList.remove("fa-eye-slash");
    icon.classList.add("fa-eye"); // mata terbuka
  }
}
