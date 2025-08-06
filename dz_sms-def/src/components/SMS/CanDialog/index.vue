<template src="./template.html"></template>

<script>
import { GetMemberMessageTemplate } from "@/api/member";
export default {
  name: "CanDialog",
  data() {
    return {
      dialog: false,
      can_data: [],
      active_numbers: null,
    };
  },
  methods: {
    // 打開視窗，讀取會員罐頭訊息
    Open() {
      this.can_data = [];
      GetMemberMessageTemplate().then((res) => {
        res.Data.forEach((item) => {
          this.can_data.push({
            id: item.MessageTemplateID,
            title: item.Title,
            content: item.Content,
          });
        });
        this.dialog = true;
      });
    },
    // 關閉視窗，重置資料
    Close() {
      this.can_data = [];
      this.active_numbers = null;
      this.dialog = false;
    },
    // 選取罐頭訊息
    ChooseMessage(index) {
      this.active_numbers = index;
    },
    // 將選取的罐頭訊息回傳至父組件
    AppendMessage() {
      if (this.active_numbers != null) {
        let message = this.can_data[this.active_numbers].content;
        this.$emit("append-message", message);
        this.Close();
      }
    },
  },
  watch: {
    dialog() {
      this.dialog ? "" : (this.active_numbers = null);
    },
  },
};
</script>