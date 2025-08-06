<template src="./template.html"></template>

<script>
import { DeleteContactInfoData } from "@/api/member";
export default {
  name: "DeleteContactDialog",
  data() {
    return {
      id: -1,
      dialog: false,
    };
  },
  methods: {
    // 打開視窗，設定資料
    Open(item) {
      this.id = item.ContactID;
      this.dialog = true;
    },
    // 關閉視窗，重置資料
    Close() {
      this.id = -1;
      this.dialog = false;
    },
    // 刪除聯絡人資料
    DeleteContact() {
      DeleteContactInfoData().then((res) => {
        if (res.code == 200) {
          this.$emit("load-data");
          this.Close();
          this.$store.commit("SetSnackBar", {
            status: true,
            content: "已成功刪除聯絡人",
          });
        } else {
          this.$store.commit("SetDialog", {
            status: true,
            content: res.Data,
          });
        }
      });
    },
  },
};
</script>