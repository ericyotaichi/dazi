<template src="./template.html"></template>

<script>
import { DelScheduleMessage } from "@/api/message";
export default {
  name: "CancelCycleDialog",
  data() {
    return {
      dialog: false,
      id: 0,
    };
  },
  methods: {
    // 打開視窗
    Open(item) {
      this.id = item.MessageScheduleID;
      this.dialog = true;
    },
    // 重置資料
    Reset() {
      this.id = -1;
      this.dialog = false;
    },
    // 取消週期性簡訊
    async CancelCycle() {
      DelScheduleMessage(this.id).then((res) => {
        if (res.code == 200) {
          this.$emit("load-data");
          this.$store.commit("SetDialog", {
            title: "取消完成",
            content: "你已成功取消此週期性預約",
            status: true,
          });
          this.Reset();
        } else {
          this.$store.commit("SetDialog", {
            title: "發生錯誤",
            content: res.Msg,
            status: true,
          });
        }
      });
    },
  },
};
</script>