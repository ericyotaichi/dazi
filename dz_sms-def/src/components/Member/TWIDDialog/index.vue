<template src="./template.html"></template>

<script>
import { GetMIDValidate } from "@/api/member";
export default {
  name: "MainDialog",
  props: {
    dialog: {
      require: true,
      type: Boolean,
    },
  },
  data() {
    return {
      TWID: "",
    };
  },
  methods: {
    // 關閉視窗
    CloseDialog() {
      this.$emit("close-action");
    },
    // 執行MID身份驗證
    Validate() {
      GetMIDValidate(this.TWID).then((res) => {
        if (res.code == 200) {
          let form = res.Data.split("<body>")[1];
          form = form.split("<script>")[0];
          document.querySelector("body").insertAdjacentHTML("afterend", form);
          document.querySelector("#MID_Form").submit();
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
