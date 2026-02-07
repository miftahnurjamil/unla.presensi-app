// Ensure user is authenticated and is a lecturer
checkAuth();
const user = getUser();
if (user.role !== 'dosen') {
    window.location.href = '/soa-kehadiran-php/';
}

let currentSessionId = null;
let selectedCourseId = null;

document.addEventListener('DOMContentLoaded', async () => {
    document.getElementById('userInfo').textContent = `${user.username} (${user.role})`;
    
    await loadCourses();
});

async function loadCourses() {
    const courses = await apiCall('/dosen/courses');
    
    if (!courses) return;

    const courseSelect = document.getElementById('courseSelect');
    const courseList = document.getElementById('courseList');
    
    courseSelect.innerHTML = '<option value="">-- Pilih Matakuliah --</option>';
    courseList.innerHTML = '';

    courses.forEach(course => {
        const option = document.createElement('option');
        option.value = course.id;
        option.textContent = `${course.kode} - ${course.nama}`;
        courseSelect.appendChild(option);

        const li = document.createElement('li');
        li.textContent = course.kode;
        li.onclick = () => selectCourse(course.id);
        courseList.appendChild(li);
    });

    courseSelect.addEventListener('change', (e) => {
        if (e.target.value) {
            selectCourse(e.target.value);
        }
    });
}

function selectCourse(courseId) {
    selectedCourseId = courseId;
    document.getElementById('sessionControl').style.display = 'block';
}

async function startSession() {
    if (!selectedCourseId) {
        showAlert('Pilih matakuliah terlebih dahulu', 'error');
        return;
    }

    const result = await apiCall('/kehadiran/start-session', 'POST', {
        course_id: selectedCourseId
    });

    if (result) {
        currentSessionId = result.session_id;
        showAlert('Sesi dimulai', 'success');
        document.getElementById('endSessionBtn').style.display = 'block';
        
        // Start QR scanner
        startQRScanner();
    }
}

async function endSession() {
    if (!currentSessionId) {
        showAlert('Tidak ada sesi aktif', 'error');
        return;
    }

    const result = await apiCall('/kehadiran/end-session', 'POST', {
        session_id: currentSessionId
    });

    if (result) {
        showAlert('Sesi ditutup', 'success');
        currentSessionId = null;
        document.getElementById('endSessionBtn').style.display = 'none';
    }
}

function startQRScanner() {
    const video = document.getElementById('qrVideo');
    
    navigator.mediaDevices.getUserMedia({ video: { facingMode: 'environment' } })
        .then(stream => {
            video.srcObject = stream;
            video.play();
            scanQRCode(video);
        })
        .catch(err => {
            showAlert('Tidak dapat mengakses kamera: ' + err.message, 'error');
        });
}

function scanQRCode(video) {
    const canvas = document.createElement('canvas');
    canvas.width = video.videoWidth;
    canvas.height = video.videoHeight;
    const ctx = canvas.getContext('2d');

    const scan = () => {
        if (video.readyState === video.HAVE_ENOUGH_DATA) {
            ctx.drawImage(video, 0, 0, canvas.width, canvas.height);
            const imageData = ctx.getImageData(0, 0, canvas.width, canvas.height);
            const code = jsQR(imageData.data, canvas.width, canvas.height);

            if (code) {
                handleQRCode(code.data);
            }
        }
        requestAnimationFrame(scan);
    };

    scan();
}

async function handleQRCode(qrData) {
    // Extract NPM from QR code format: NPM_<number>_<timestamp>
    const parts = qrData.split('_');
    if (parts[0] !== 'NPM' || !parts[1]) {
        showAlert('Format QR Code tidak valid', 'error');
        return;
    }

    const npm = parts[1];

    if (!currentSessionId) {
        showAlert('Mulai sesi terlebih dahulu', 'error');
        return;
    }

    const result = await apiCall('/kehadiran/record', 'POST', {
        session_id: currentSessionId,
        npm: npm
    });

    if (result) {
        showAlert(`${npm} - Kehadiran tercatat`, 'success');
        await loadSessionAttendance();
    }
}

async function loadSessionAttendance() {
    if (!currentSessionId) return;

    const attendance = await apiCall(`/kehadiran/session?session_id=${currentSessionId}`);
    
    if (!attendance) return;

    const tbody = document.getElementById('attendanceTable');
    tbody.innerHTML = '';

    attendance.forEach((record, index) => {
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td>${index + 1}</td>
            <td>${record.npm}</td>
            <td>${record.nama}</td>
            <td>${new Date(record.waktu_scan).toLocaleString('id-ID')}</td>
        `;
        tbody.appendChild(tr);
    });
}

// Auto-refresh attendance list
setInterval(loadSessionAttendance, 5000);
