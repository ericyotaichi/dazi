<template src="./template.html"></template>

<script>
import { CancelReservedMessage } from "@/api/message";
export default {
  name: "CancelReservationDialog",
  data() {
    return {
      dialog: false,
      id: [],
    };
  },
  methods: {
    // 打開視窗
    Open(item) {
      this.id = item;
      this.dialog = true;
    },
    // 重置資料
    Reset() {
      this.id = [];
      this.dialog = false;
    },
    // 取消預約簡訊
    CancelData() {
      let id_group = [];
      this.id.forEach((item) => id_group.push(item.MessageSendDetailID));
      CancelReservedMessage(id_group).then((res) => {
        this.Reset();
        this.$emit("load-data");
        if (id_group.length > 100) {
          let error = [];
          res.forEach((item) => {
            if (item.code != 200) {
              error.push(item.Msg);
            }
          });
          if (error.length <= 0) {
            this.$store.commit("SetDialog", {
              title: "取消成功",
              content: "已成功取消預約的訊息",
              status: true,
            });
          } else {
            this.$store.commit("SetDialog", {
              title: "發生錯誤",
              content: error.join("<br/>"),
              status: true,
            });
          }
        } else {
          if (res.code == 200) {
            this.$store.commit("SetDialog", {
              title: "取消成功",
              content: "已成功取消預約的訊息",
              status: true,
            });
          } else {
            this.$store.commit("SetDialog", {
              title: "發生錯誤",
              content: res.Msg,
              status: true,
            });
          }
        }
      });
    },
  },
};
</script>
