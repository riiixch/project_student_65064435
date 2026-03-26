<template>
  <div class="main-wrapper py-5">
    <div class="container">
      <div class="card main-card shadow-lg border-0">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center border-0">
          <h5 class="mb-0 fw-bold border-start border-primary border-4 ps-3">รายชื่อนักศึกษา</h5>
          <button class="btn btn-primary btn-add shadow-sm px-4" @click="openModal()">
            <i class="bi bi-plus-lg me-2"></i>เพิ่มนักศึกษาใหม่
          </button>
        </div>
        <div class="card-body p-0">
          <div v-if="loading" class="text-center py-5">
            <div class="spinner-grow text-primary" role="status">
              <span class="visually-hidden">กำลังโหลด...</span>
            </div>
            <p class="mt-3 text-muted">กำลังโหลดข้อมูลระบบ...</p>
          </div>
          <div v-else class="table-responsive">
            <table class="table table-custom mb-0">
              <thead>
                <tr>
                  <th class="ps-4">รหัส</th>
                  <th>ชื่อ-นามสกุล</th>
                  <th>เบอร์โทรศัพท์</th>
                  <th>อีเมล</th>
                  <th>คณะ</th>
                  <th class="text-center pe-4">จัดการ</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="student in students" :key="student.student_id">
                  <td class="ps-4 fw-bold text-muted">#{{ student.student_id }}</td>
                  <td>
                    <div class="d-flex align-items-center">
                      <div class="avatar-sm me-3 text-primary bg-primary-light">
                        {{ student.first_name.charAt(0) }}
                      </div>
                      <div>
                        <div class="fw-bold">{{ student.first_name }} {{ student.last_name }}</div>
                      </div>
                    </div>
                  </td>
                  <td>{{ student.phone || '-' }}</td>
                  <td>{{ student.email || '-' }}</td>
                  <td>
                    <span class="badge badge-faculty" :class="getFacultyClass(student.faculty)">
                      {{ student.faculty }}
                    </span>
                  </td>
                  <td class="text-center pe-4">
                    <div class="btn-group gap-2">
                      <button class="btn btn-sm btn-light-warning" @click="openModal(student)" title="แก้ไข">
                        แก้ไข
                      </button>
                      <button class="btn btn-sm btn-light-danger" @click="confirmDelete(student)" title="ลบ">
                        ลบ
                      </button>
                    </div>
                  </td>
                </tr>
                <tr v-if="students.length === 0">
                  <td colspan="6" class="text-center py-5">
                    <div class="empty-state">
                      <i class="bi bi-person-x display-4 text-muted mb-3 d-block"></i>
                      <p class="text-muted">ไม่พบข้อมูลนักศึกษาในระบบ</p>
                    </div>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>

    <!-- Student Modal -->
    <div class="modal fade" :class="{ show: showModal }" :style="{ display: showModal ? 'block' : 'none' }" tabindex="-1"
      role="dialog">
      <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow-2xl">
          <div class="modal-header border-0 pb-0">
            <h5 class="modal-title fw-bold">
              {{ isEdit ? 'แก้ไขข้อมูลนักศึกษา' : 'เพิ่มนักศึกษาใหม่' }}
            </h5>
            <button type="button" class="btn-close" @click="closeModal"></button>
          </div>
          <form @submit.prevent="saveStudent">
            <div class="modal-body p-4 text-start">
              <div class="row g-3">
                <div class="col-md-6">
                  <label class="form-label small text-muted text-uppercase fw-bold">ชื่อจริง</label>
                  <input v-model="form.first_name" type="text" class="form-control custom-input"
                    placeholder="ระบุชื่อจริง" required>
                </div>
                <div class="col-md-6">
                  <label class="form-label small text-muted text-uppercase fw-bold">นามสกุล</label>
                  <input v-model="form.last_name" type="text" class="form-control custom-input"
                    placeholder="ระบุนามสกุล" required>
                </div>
                <div class="col-12">
                  <label class="form-label small text-muted text-uppercase fw-bold">เบอร์โทรศัพท์</label>
                  <input v-model="form.phone" type="text" class="form-control custom-input"
                    placeholder="ตัวอย่าง: 0812345678">
                </div>
                <div class="col-12">
                  <label class="form-label small text-muted text-uppercase fw-bold">อีเมล</label>
                  <input v-model="form.email" type="email" class="form-control custom-input"
                    placeholder="ตัวอย่าง: student@university.ac.th">
                </div>
                <div class="col-12">
                  <label class="form-label small text-muted text-uppercase fw-bold">คณะ</label>
                  <select v-model="form.faculty" class="form-select custom-input" required>
                    <option value="" disabled>เลือกคณะ</option>
                    <option v-for="faculty in faculties" :key="faculty" :value="faculty">
                      {{ faculty }}
                    </option>
                  </select>
                </div>
              </div>
            </div>
            <div class="modal-footer border-0 pt-0">
              <button type="button" class="btn btn-light px-4" @click="closeModal">ยกเลิก</button>
              <button type="submit" class="btn btn-primary btn-save px-5" :disabled="saving">
                {{ saving ? 'กำลังบันทึก...' : 'บันทึกข้อมูล' }}
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <!-- Confirm Delete Modal -->
    <div class="modal fade" :class="{ show: showDeleteModal }" :style="{ display: showDeleteModal ? 'block' : 'none' }" tabindex="-1">
      <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 shadow-2xl">
          <div class="modal-body p-4 text-center">
            <div class="modal-icon mb-3">
              <i class="bi bi-exclamation-circle text-danger display-4"></i>
            </div>
            <h5 class="fw-bold mb-2">ยืนยันการลบ</h5>
            <p class="text-muted mb-4 small">คุณต้องการลบข้อมูลของ <br><strong>{{ studentToDelete?.first_name }} {{ studentToDelete?.last_name }}</strong> ใช่หรือไม่?</p>
            <div class="d-flex gap-2 justify-content-center">
              <button type="button" class="btn btn-light px-4" @click="closeDeleteModal">ยกเลิก</button>
              <button type="button" class="btn btn-danger px-4" @click="deleteStudent" :disabled="deleting">
                {{ deleting ? 'กำลังลบ...' : 'ยืนยันการลบ' }}
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Backdrop common for all modals -->
    <div v-if="showModal || showDeleteModal" class="modal-backdrop fade show"></div>

    <!-- Toast Notification -->
    <div class="toast-container position-fixed bottom-0 end-0 p-3">
      <div v-for="toast in toasts" :key="toast.id" class="toast show animate-slide-in" :class="toast.type === 'success' ? 'bg-success' : 'bg-danger'" role="alert">
        <div class="d-flex align-items-center p-3 text-white">
          <i class="bi me-2" :class="toast.type === 'success' ? 'bi-check-circle-fill' : 'bi-exclamation-triangle-fill'"></i>
          <div class="toast-body p-0">
            {{ toast.message }}
          </div>
          <button type="button" class="btn-close btn-close-white ms-auto" @click="removeToast(toast.id)"></button>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import axios from 'axios';

export default {
  name: 'HomeView',
  data() {
    return {
      students: [],
      faculties: [
        'เทคโนโลยีสารสนเทศ',
        'วิศวกรรมศาสตร์',
        'วิทยาศาสตร์',
        'บริหารธุรกิจ',
        'ศิลปศาสตร์',
        'นิเทศศาสตร์',
        'ครุศาสตร์'
      ],
      loading: false,
      saving: false,
      deleting: false,
      showModal: false,
      showDeleteModal: false,
      isEdit: false,
      studentToDelete: null,
      form: {
        student_id: null,
        first_name: '',
        last_name: '',
        phone: '',
        email: '',
        faculty: ''
      },
      toasts: [],
      apiUrl: 'http://localhost/project_student_65064435/api/students.php'
    };
  },
  mounted() {
    this.fetchStudents();
  },
  methods: {
    async fetchStudents() {
      this.loading = true;
      try {
        const response = await axios.get(this.apiUrl);
        this.students = response.data;
      } catch (error) {
        console.error('Error fetching students:', error);
        this.showToast('ไม่สามารถโหลดข้อมูลนักศึกษาได้ กรุณาตรวจสอบการเชื่อมต่อกับ API', 'error');
      } finally {
        this.loading = false;
      }
    },
    openModal(student = null) {
      if (student) {
        this.isEdit = true;
        this.form = { ...student };
      } else {
        this.isEdit = false;
        this.form = {
          student_id: null,
          first_name: '',
          last_name: '',
          phone: '',
          email: '',
          faculty: ''
        };
      }
      this.showModal = true;
    },
    closeModal() {
      this.showModal = false;
    },
    async saveStudent() {
      this.saving = true;
      try {
        if (this.isEdit) {
          await axios.put(`${this.apiUrl}?id=${this.form.student_id}`, this.form);
          this.showToast('แก้ไขข้อมูลนักศึกษาสำเร็จ', 'success');
        } else {
          await axios.post(this.apiUrl, this.form);
          this.showToast('เพิ่มนักศึกษาใหม่สำเร็จ', 'success');
        }
        await this.fetchStudents();
        this.closeModal();
      } catch (error) {
        console.error('Error saving student:', error);
        this.showToast('เกิดข้อผิดพลาดในการบันทึกข้อมูล', 'error');
      } finally {
        this.saving = false;
      }
    },
    confirmDelete(student) {
      this.studentToDelete = student;
      this.showDeleteModal = true;
    },
    closeDeleteModal() {
      this.showDeleteModal = false;
      this.studentToDelete = null;
    },
    async deleteStudent() {
      if (!this.studentToDelete) return;
      this.deleting = true;
      try {
        await axios.delete(`${this.apiUrl}?id=${this.studentToDelete.student_id}`);
        this.showToast('ลบข้อมูลนักศึกษาสำเร็จ', 'success');
        await this.fetchStudents();
        this.closeDeleteModal();
      } catch (error) {
        console.error('Error deleting student:', error);
        this.showToast('ไม่สามารถลบข้อมูลได้', 'error');
      } finally {
        this.deleting = false;
      }
    },
    showToast(message, type = 'success') {
      const id = Date.now();
      this.toasts.push({ id, message, type });
      setTimeout(() => {
        this.removeToast(id);
      }, 3000);
    },
    removeToast(id) {
      this.toasts = this.toasts.filter(t => t.id !== id);
    },
    getFacultyClass(faculty) {
      const classes = {
        'เทคโนโลยีสารสนเทศ': 'bg-primary-soft text-primary',
        'วิศวกรรมศาสตร์': 'bg-danger-soft text-danger',
        'วิทยาศาสตร์': 'bg-info-soft text-info',
        'บริหารธุรกิจ': 'bg-success-soft text-success',
        'ศิลปศาสตร์': 'bg-warning-soft text-dark',
        'นิเทศศาสตร์': 'bg-secondary-soft text-dark',
        'ครุศาสตร์': 'bg-purple-soft text-purple'
      };
      return classes[faculty] || 'bg-light text-dark';
    }
  }
};
</script>

<style scoped>
@import url('https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;600;700&display=swap');

.main-wrapper {
  font-family: 'Sarabun', sans-serif;
  background-color: #f8fafc;
  min-height: 100vh;
}

.text-gradient {
  background: linear-gradient(90deg, #0d6efd, #00d2ff);
  -webkit-background-clip: text;
  background-clip: text;
  -webkit-text-fill-color: transparent;
}

.main-card {
  border-radius: 16px;
  overflow: hidden;
  background: white;
}

.table-custom thead th {
  background-color: #f1f5f9;
  color: #64748b;
  font-weight: 600;
  font-size: 0.8rem;
  text-transform: uppercase;
  letter-spacing: 0.05em;
  padding: 1.25rem 1rem;
  border-bottom: none;
}

.table-custom tbody td {
  padding: 1.25rem 1rem;
  vertical-align: middle;
  border-bottom: 1px solid #f1f5f9;
}

.table-custom tr:last-child td {
  border-bottom: none;
}

.table-custom tr:hover {
  background-color: #f8fafc;
}

.avatar-sm {
  width: 40px;
  height: 40px;
  border-radius: 10px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-weight: 700;
  font-size: 1.1rem;
}

.bg-primary-light {
  background-color: #e0e7ff;
}

/* Badge styles */
.badge-faculty {
  padding: 0.5rem 0.75rem;
  border-radius: 8px;
  font-weight: 500;
  font-size: 0.8rem;
}

.bg-primary-soft {
  background-color: #e0f2fe;
}

.bg-danger-soft {
  background-color: #fee2e2;
}

.bg-info-soft {
  background-color: #e0f7fa;
}

.bg-success-soft {
  background-color: #dcfce7;
}

.bg-warning-soft {
  background-color: #fef9c3;
}

.bg-secondary-soft {
  background-color: #f1f5f9;
}

.bg-purple-soft {
  background-color: #f3e8ff;
}

.text-purple {
  color: #9333ea;
}

/* Button styles */
.btn-add {
  border-radius: 10px;
  font-weight: 600;
  transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.btn-add:hover {
  transform: translateY(-2px);
  box-shadow: 0 10px 15px -3px rgba(13, 110, 253, 0.3);
}

.btn-light-warning {
  background-color: #fffbeb;
  color: #d97706;
  border: none;
  font-weight: 500;
}

.btn-light-warning:hover {
  background-color: #fef3c7;
}

.btn-light-danger {
  background-color: #fef2f2;
  color: #dc2626;
  border: none;
  font-weight: 500;
}

.btn-light-danger:hover {
  background-color: #fee2e2;
}

/* Modal & Input styles */
.modal-backdrop {
  z-index: 1040;
}

.modal {
  z-index: 1050;
}

.shadow-2xl {
  box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
}

.custom-input {
  border-radius: 10px;
  padding: 0.75rem 1rem;
  border: 1px solid #e2e8f0;
  transition: all 0.2s;
}

.custom-input:focus {
  border-color: #3b82f6;
  box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
}

.btn-save {
  border-radius: 10px;
  font-weight: 600;
  padding: 0.75rem 1.5rem;
}

.empty-state {
  opacity: 0.6;
}

.modal-icon i {
  font-size: 3.5rem;
}

/* Toast styling */
.toast {
  border-radius: 12px;
  border: none;
  box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
}

.toast-container {
  z-index: 2000;
}

@keyframes slideIn {
  from {
    transform: translateX(100%);
    opacity: 0;
  }
  to {
    transform: translateX(0);
    opacity: 1;
  }
}

.animate-slide-in {
  animation: slideIn 0.3s ease-out forwards;
}
</style>
