<template src="./template.html"></template>

<script>
import { validName } from "@/common/validate.js";
import { SignUp, SignUpVerity, CheckAccount } from "@/api/member";
import Dialog from "@/components/SignUp/Dialog/index";
export default {
  name: "SignUp",
  components: {
    Dialog,
  },
  data() {
    return {
      step: 1,
      name: "",
      account: "",
      password: "",
      re_password: "",
      verity: "",
      expire_time: "",
      count_down: "",
      count_down_timer: null,
    };
  },
  methods: {
    // 檢查註冊表單
    VerifyForm() {
      let phone_reg = /^[0-9]{10}$/g;
      if (this.name == "" || !validName(this.name)) {
        this.$store.commit("SetDialog", {
          title: "發生錯誤",
          content: "請輸入正確的姓名",
          status: true,
        });
        this.step = 1;
      } else if (this.account == "" || !phone_reg.test(this.account)) {
        this.$store.commit("SetDialog", {
          title: "發生錯誤",
          content: "請輸入正確的手機號碼",
          status: true,
        });
        this.step = 1;
      } else if (this.password == "" || this.re_password != this.password) {
        this.$store.commit("SetDialog", {
          title: "發生錯誤",
          content: "請輸入您的密碼",
          status: true,
        });
        this.step = 1;
      } else if (this.re_password == "" || this.re_password != this.password) {
        this.$store.commit("SetDialog", {
          title: "發生錯誤",
          content: "兩次密碼輸入不一致",
          status: true,
        });
        this.step = 1;
      } else {
        this.CreateAccount();
      }
    },
    // 註冊會員
    CreateAccount() {
      SignUp(this.name, this.account, this.password).then((res) => {
        if (res.code == 200) {
          this.expire_time = res.Data.ExpireTime;
          this.count_down_timer = setInterval(() => {
            this.CountDown();
          }, 1000);
          this.step = 2;
        }
      });
    },
    // 核對驗證碼
    VerifyAccount() {
      SignUpVerity(this.account, this.verity).then((res) => {
        if (res.code == 200) {
          this.$store.commit("SetDialog", {
            title: "註冊成功",
            content: "註冊成功，請重新登入!",
            status: true,
          });
          this.$router.push("/login");
        } else {
          this.$store.commit("SetDialog", {
            title: "發生錯誤",
            content: res.Msg,
            status: true,
          });
        }
      });
    },
    // 倒數計時
    CountDown() {
      // 取得過期時間的 Date 物件
      var expireTime = new Date(this.expire_time);

      // 取得現在的時間
      var currentTime = new Date();

      // 計算距離過期時間的毫秒數
      var timeDiff = expireTime - currentTime;

      // 如果時間差小於等於0，表示已經過期
      if (timeDiff <= 0) {
        clearInterval(this.CountDown());
        return "00:00";
      }

      // 計算分鐘和秒數
      var minutes = Math.floor(timeDiff / (60 * 1000));
      var seconds = Math.floor((timeDiff % (60 * 1000)) / 1000);

      // 補零
      var formattedMinutes = minutes < 10 ? "0" + minutes : minutes;
      var formattedSeconds = seconds < 10 ? "0" + seconds : seconds;

      // 回傳格式化後的字串
      this.count_down = formattedMinutes + ":" + formattedSeconds;
    },
    // 檢查是否登入
    CheckLogin() {
      CheckAccount().then((res) => {
        if (res != "error") {
          this.$router.push("/member/edit_member_info");
        } else {
          this.$PageInit(this, "會員註冊 | 大力簡訊 | 商務簡訊平台");
        }
      });
    },
  },
  created() {
    this.CheckLogin();
  },
};
</script>
