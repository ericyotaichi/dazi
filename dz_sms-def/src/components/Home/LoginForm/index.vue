<template src="./template.html"></template>

<script>
import { Login, CheckAccount } from "@/api/member";
import { SetCookie, DeleteCookie } from "@/common/cookie";
export default {
  name: "HomeLoginForm",
  data() {
    return {
      account: "",
      password: "",
    };
  },
  methods: {
    // 登入
    Login() {
      if (this.account != "" && this.password != "") {
        Login(this.account, this.password).then((res) => {
          if (res.code == 200) {
            SetCookie("user_token", res.Data.Token);
            SetCookie("user_data", JSON.stringify(res.Data.Member));
            this.$store.commit("SetLoginStatus", true);
            this.$store.commit("SetUserData", res.Data.Member);
            this.$router.push("/member/edit_member_info");
          } else {
            this.$store.commit("SetDialog", {
              title: "登入失敗",
              content: "請輸入正確得帳號或密碼",
              status: true,
            });
          }
        });
      } else {
        this.$store.commit("SetDialog", {
          title: "登入失敗",
          content: "請正確填入帳號與密碼",
          status: true,
        });
      }
    },
    // 登出
    Logout() {
      DeleteCookie("user_token");
      DeleteCookie("user_data");
      this.$store.commit("SetLoginStatus", false);
      this.$store.commit("SetUserData", {});
    },
    // 檢查是否登入
    CheckLogin() {
      CheckAccount();
    },
  },
  created() {
    this.CheckLogin();
  },
  computed: {
    login_status() {
      return this.$store.state.login_status;
    },
    user_data() {
      return this.$store.state.user_data;
    },
  },
};
</script>