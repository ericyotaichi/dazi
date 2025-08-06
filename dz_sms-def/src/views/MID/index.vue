<template src="./template.html"></template>

<script>
export default {
  name: "MIDResult",
  data() {
    return {
      status: 0,
      msg: "",
    };
  },
  computed: {
    title() {
      return this.status == 0
        ? ""
        : this.status == "200"
        ? "完成驗證"
        : "驗證失敗";
    },
    content() {
      return this.status == 0
        ? ""
        : this.status == "200"
        ? "恭喜您，您的帳號已經完成MID身份識別認證，現在您可以開始使用平台的簡訊寄送功能了！"
        : "因為提供的門號資訊與身份資訊不符合因此驗證不通過，請確認後重新嘗試驗證";
    },
  },
  created() {
    if (this.$route.query.code && this.$route.query.msg) {
      this.status = this.$route.query.code;
      this.msg = this.$route.query.msg;
      this.$PageInit(this, "MID身份驗證結果 | 大力簡訊 | 商務簡訊平台");
    } else {
      return this.$router.push("/");
    }
  },
};
</script>
