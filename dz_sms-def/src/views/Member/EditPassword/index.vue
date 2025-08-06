<template src="./template.html"></template>

<script>
import { UpdateMemberPassword } from "@/api/member";
import { DeleteCookie } from "@/common/cookie";
export default {
  name: "EditPassword",
  data() {
    return {
      password: "",
      re_password: "",
    };
  },
  methods: {
    // 更新密碼
    UpdateData() {
      if (this.password == this.re_password) {
        UpdateMemberPassword(this.password).then((res) => {
          if (res.code == 200) {
            this.$store.commit("SetDialog", {
              title: "修改成功",
              content: "密碼修改成功，請重新登入",
              status: true,
            });
            DeleteCookie("user_token");
            DeleteCookie("user_data");
            this.$store.commit("SetLoginStatus", false);
            this.$store.commit("SetUserData", {});
            this.$router.push("/login");
          } else {
            this.$store.commit("SetDialog", {
              title: "發生錯誤",
              content: res.Msg,
              status: true,
            });
          }
        });
      } else {
        this.$store.commit("SetDialog", {
          title: "發生錯誤",
          content: "兩次輸入的密碼不一致",
          status: true,
        });
      }
    },
  },
  created() {
    this.$PageInit(this, "修改密碼 | 大力簡訊 | 商務簡訊平台");
  },
};
</script>
