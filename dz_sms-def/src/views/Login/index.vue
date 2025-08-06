<template src="./template.html"></template>

<script>
import { Login, CheckAccount } from "@/api/member";
import { SetCookie } from "@/common/cookie";
export default {
  name: "Login",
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
            this.GetPoints(res.Data.Member);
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
    // 登入後取得會員目前點數，更新資料並儲存至cookie
    GetPoints(user_data) {
      CheckAccount().then((res) => {
        if (res != "error") {
          if (res.Data == null || res.Data <= 0) {
            user_data.Points = 0;
          } else {
            user_data.Points = res.Data;
          }
          SetCookie("user_data", JSON.stringify(user_data));
          this.$store.commit("SetUserData", user_data);

          this.$store.commit("SetLoginStatus", true);
          this.$router.push("/member/edit_member_info");
        }
      });
    },
    // 檢查是否登入
    CheckLogin() {
      CheckAccount().then((res) => {
        if (res != "error") {
          this.$router.push("/member/edit_member_info");
        } else {
          this.$PageInit(this, "會員登入 | 大力簡訊 | 商務簡訊平台");
        }
      });
    },
  },
  created() {
    this.CheckLogin();
  },
};
</script>
