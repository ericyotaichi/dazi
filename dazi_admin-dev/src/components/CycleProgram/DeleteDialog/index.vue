<template src="./template.html"></template>

<script>
import { DeleteScheduleData } from "@/api/member";
export default {
  name: "DeleteCycleDialog",
  data() {
    return {
      id: -1,
      dialog: false,
    };
  },
  methods: {
    // 打開視窗，設定資料
    Open(item) {
      this.id = item.MessageScheduleID;
      this.dialog = true;
    },
    // 關閉視窗，初始化資料
    Close() {
      this.id = -1;
      this.dialog = false;
    },
    // 刪除週期性訊息
    DeleteGroup() {
      DeleteScheduleData().then((res) => {
        if (res.code == 200) {
          this.$emit("load-data");
          this.Close();
          this.$store.commit("SetSnackBar", {
            status: true,
            content: "已成功取消預約簡訊",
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