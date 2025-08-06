<template src="./template.html"></template>

<script>
import { DeleteRuleData } from "@/api/rule";
export default {
  name: "ProgramDeleteDialog",
  data() {
    return {
      id: -1,
      dialog: false,
    };
  },
  methods: {
    // 開啟視窗，設定資料
    Open(item) {
      this.id = item.MessageRuleID;
      this.dialog = true;
    },
    // 關閉視窗，初始化資料
    Close() {
      this.id = -1;
      this.dialog = false;
    },
    // 刪除扣點規則
    SendDelete() {
      DeleteRuleData(this.id).then((res) => {
        if (res.code == 200) {
          this.$store.commit("SetSnackBar", {
            status: true,
            content: "已成功刪除規則",
          });
          this.Close();
          this.$emit("load-data");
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