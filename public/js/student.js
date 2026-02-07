// Ensure user is authenticated and is a student
checkAuth();
const user = getUser();
if (user.role !== 'mahasiswa') {
    window.location.href = '/soa-kehadiran-php/';
}

document.addEventListener('DOMContentLoaded', async () => {
    document.getElementById('userInfo').textContent = `${user.username} (${user.role})`;
    
    await loadProfile();
    await loadCourses();
});

async function loadProfile() {
    const profile = await apiCall('/mahasiswa/profile');
    
    if (!profile) return;

    document.getElementById('studentName').textContent = profile.nama;
    document.getElementById('studentNPM').textContent = profile.npm;
    document.getElementById('studentEmail').textContent = profile.email;

    // Generate QR Code
    const qrContainer = document.getElementById('qrCanvas').parentElement;
    qrContainer.innerHTML = '<canvas id="qrCanvas"></canvas>';
    
    new QRCode(document.getElementById('qrCanvas'), {
        text: profile.kode_qr,
        width: 200,
        height: 200,
        colorDark: '#000000',
        colorLight: '#ffffff',
        correctLevel: QRCode.CorrectLevel.H
    });
}

async function loadCourses() {
    const courses = await apiCall('/mahasiswa/courses');
    
    if (!courses) return;

    const coursesList = document.getElementById('coursesList');
    coursesList.innerHTML = '';

    for (const course of courses) {
        const stats = await apiCall(`/kehadiran/stats?course_id=${course.id}`);
        const percentage = stats && stats.total_sessions > 0 
            ? Math.round((stats.attended_count / stats.total_sessions) * 100)
            : 0;

        const courseCard = document.createElement('div');
        courseCard.className = 'course-card';
        courseCard.innerHTML = `
            <h4>${course.kode} - ${course.nama}</h4>
            <p><strong>Dosen:</strong> ${course.nama_dosen}</p>
            <p><strong>SKS:</strong> ${course.sks}</p>
            <div class="course-stats">
                <div class="stat">
                    <span class="stat-value">${stats?.attended_count || 0}</span>
                    <span class="stat-label">Hadir</span>
                </div>
                <div class="stat">
                    <span class="stat-value">${stats?.total_sessions || 0}</span>
                    <span class="stat-label">Total Sesi</span>
                </div>
                <div class="stat">
                    <span class="stat-value">${percentage}%</span>
                    <span class="stat-label">Persentase</span>
                </div>
            </div>
            <button onclick="loadAttendanceDetail(${course.id})" style="margin-top: 10px; padding: 8px 12px; background: #667eea; color: white; border: none; border-radius: 5px; cursor: pointer;">Lihat Detail</button>
        `;
        coursesList.appendChild(courseCard);
    }
}

async function loadAttendanceDetail(courseId) {
    const attendance = await apiCall(`/kehadiran/student?course_id=${courseId}`);
    
    if (!attendance) return;

    const historyDiv = document.getElementById('attendanceHistory');
    historyDiv.innerHTML = '<h4>Riwayat Kehadiran</h4>';

    if (attendance.length === 0) {
        historyDiv.innerHTML += '<p>Belum ada data kehadiran</p>';
        return;
    }

    const table = document.createElement('table');
    table.innerHTML = `
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Jam Mulai</th>
                <th>Jam Selesai</th>
                <th>Status</th>
                <th>Jam Scan</th>
            </tr>
        </thead>
        <tbody>
        </tbody>
    `;

    const tbody = table.querySelector('tbody');
    attendance.forEach(record => {
        const tr = document.createElement('tr');
        const status = record.attended ? 'Hadir' : 'Tidak Hadir';
        const statusColor = record.attended ? 'green' : 'red';
        tr.innerHTML = `
            <td>${new Date(record.waktu_mulai).toLocaleDateString('id-ID')}</td>
            <td>${new Date(record.waktu_mulai).toLocaleTimeString('id-ID')}</td>
            <td>${record.waktu_selesai ? new Date(record.waktu_selesai).toLocaleTimeString('id-ID') : '-'}</td>
            <td><span style="color: ${statusColor}; font-weight: bold;">${status}</span></td>
            <td>${record.waktu_scan ? new Date(record.waktu_scan).toLocaleTimeString('id-ID') : '-'}</td>
        `;
        tbody.appendChild(tr);
    });

    historyDiv.appendChild(table);
}
