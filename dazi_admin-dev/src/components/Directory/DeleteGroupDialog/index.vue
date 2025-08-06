<template src="./template.html"></template>

<script>
import { DeleteDirectoryGroupData } from "@/api/member";
export default {
  name: "DeleteGroupDialog",
  data() {
    return {
      id: -1,
      dialog: false,
    };
  },
  methods: {
    // 打開視窗，設定資料
    Open(item) {
      this.id = item.ContactGroupID;
      this.dialog = true;
    },
    // 關閉視窗，初始化資料
    Close() {
      this.id = -1;
      this.dialog = false;
    },
    // 刪除通訊錄群組資料
    DeleteGroup() {
      DeleteDirectoryGroupData(this.id).then((res) => {
        if (res.code == 200) {
          this.$emit("load-data");
          this.Close();
          this.$store.commit("SetSnackBar", {
            status: true,
            content: "已成功刪除通訊錄群組",
          });
        } else {
          this.$store.commit("SetDialog", {
            status: true,
            content: res.Msg,
          });
        }
      });
    },
  },
};
</script>