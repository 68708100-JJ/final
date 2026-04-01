<template>
  <h2></h2>
  <div class="container mt-4">
    <h2 class="mb-3">รายชื่อลูกค้า</h2>
    
    <table class="table table-bordered table-striped">
      <thead class="table-success">
        <tr>
          <th>รหัสสินค้า</th>  
          <th>ชื่อสินค้า</th>   
          <th>รายละเอียด</th>         
          <th>ราคา</th>     
          <th>จำนวน</th>      
        </tr>
      </thead>

      <tbody>
        <!-- วนลูปข้อมูล customers -->
        <tr v-for="(item,index) in customers" :key="item.customer_id">
          <td>{{ item.id  }}</td>
          <td>{{ item.name}}</td>
          <td>{{ item.description}}</td>
          <td>{{ item.price }}</td> 
          <td>{{ item.num }}</td>
        </tr>
      </tbody>
    </table>

    <!-- Loading: แสดงระหว่างรอข้อมูล -->
    <div v-if="loading" class="text-center">
      <p>กำลังโหลดข้อมูล...</p>
    </div>

    <!-- Error: แสดงเมื่อเกิดข้อผิดพลาด -->
    <div v-if="error" class="alert alert-danger">
      {{ error }}
    </div>
  </div>
</template>

<script>
import { ref, onMounted } from "vue";

export default {
  name: "CustomerList", 

  setup() {
    const customers = ref([]); 
    const loading = ref(true); 
    const error = ref(null);   
    const fetchdata = async () => {
      try {
        // เรียก API (PHP)
        const response = await fetch("http://localhost/vue_final_68708100/php_api/products.php");

        // ตรวจสอบว่าการเรียกสำเร็จหรือไม่
        if (!response.ok) {
          throw new Error("ไม่สามารถดึงข้อมูลได้");
        }

        // แปลง response เป็น JSON
        customers.value = await response.json();

      } catch (err) {
        // ถ้า error ให้เก็บข้อความไว้แสดง
        error.value = err.message;

      } finally {
        // ไม่ว่าจะสำเร็จหรือ error ให้หยุด loading
        loading.value = false;
      }
    };

    onMounted(() => {
      fetchdata(); // เรียก API ทันที
    });

    // -----------------------------
    // return ค่าไปใช้ใน template
    // -----------------------------
    return {
      customers,
      loading,
      error
    };
  }
};
</script>