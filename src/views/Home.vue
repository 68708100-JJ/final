<template>
    <h2></h2>
 <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow-lg p-4">
                    <h2 class="text-center mb-4">ฟอร์มเพิ่มสินค้า</h2>

        <form @submit.prevent="addCustomer">

          <div class="mb-3">
            <label class="form-label">ชื่อสินค้า</label>
            <input type="text" class="form-control"
              v-model="form.name" placeholder="ชื่อ" required>
          </div>

          <div class="mb-3">
            <label class="form-label">รายละเอียด</label>
            <input type="text" class="form-control"
              v-model="form.description" placeholder="รายละเอียด" required>
          </div>

          <div class="mb-3">
            <label class="form-label">ราคา</label>
            <input type="number" class="form-control"
              v-model="form.price" placeholder="ราคา" required>
          </div>

          <div class="mb-3">
            <label class="form-label">จำนวน</label>
            <input type="number" class="form-control"
              v-model="form.num" placeholder="จำนวน" required>
          </div>


          <button type="submit" class="btn btn-secondary w-100">
            บันทึก
          </button>

        </form>

        <!-- แสดงผล -->
        <div v-if="message" class="alert mt-3"
             :class="status === 'success' ? 'alert-success' : 'alert-danger'">
          {{ message }}
        </div>

      </div>
    </div>
  </div>
 </div>
</template>

<script>
export default {
  data() {
    return {
      form: {
        id: '',
        name: '',
        description: '',
        price: '',
        num: ''
      },
      message: '',
      status: ''
    }
  },
  methods: {
    async addCustomer() {
      try {
        const res = await fetch('http://localhost/vue_final_68708100/php_api/add_product.php', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json'
          },
          body: JSON.stringify(this.form)
        });

        const result = await res.json();

        this.message = result.message;
        this.status = result.status;

        // เคลียร์ฟอร์ม
        if (result.status === 'success') {
          this.form = {
            id: '',
            name: '',
            description: '',
            price: '',
            num: ''
          };
        }

      } catch (error) {
        this.message = 'เชื่อมต่อ API ไม่สำเร็จ';
        this.status = 'error';
      }
    }
  }
}
</script>