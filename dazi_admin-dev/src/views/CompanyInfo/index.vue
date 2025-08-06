<template src="./template.html"></template>

<script>
import { GetCompanyData, UpdateCompanyData } from "@/api/page";
import FroalaEditor from "@/components/FroalaEditor/";
export default {
  name: "CompanyInfo",
  components: {
    FroalaEditor,
  },
  data() {
    return {
      page_data: null,
    };
  },
  methods: {
    // 更新資料
    UpdateData() {
      UpdateCompanyData(this.page_data).then((res) => {
        if (res.code == 200) {
          this.$store.commit("SetSnackBar", {
            status: true,
            content: "已成功更新資訊",
          });
          this.GetPageData();
        } else {
          this.$store.commit("SetDialog", {
            status: true,
            content: res.Msg,
          });
        }
      });
    },
    // 取消編輯，重置資料
    CancelEdit() {
      this.GetPageData();
    },
    // 取得編輯資料
    GetPageData() {
      GetCompanyData().then((res) => {
        if (res.code == 200) {
          this.page_data = res.Data;
        } else {
          this.$store.commit("SetDialog", {
            status: true,
            content: res.Msg,
          });
        }
      });
    },
    // 取得指定的資料欄位
    GetFormData(key) {
      return this.page_data[key];
    },
  },
  created() {
    this.GetPageData();
  },
};
</script>
<style>
.image_card {
  transition: opacity 0.4s ease-in-out;
  cursor: grab;
}

.img_card_control {
  background-color: rgba(0, 0, 0, 0.541);
  transition: opacity 0.4s ease-in-out;
  opacity: 0;
}
.img_card_control.show {
  opacity: 1;
}

.show-btns {
  color: rgba(255, 255, 255, 1) !important;
}
</style>