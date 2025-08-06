<template src="./template.html"></template>

<script>
import { ForgetPassword, ResetPassword, CheckAccount } from "@/api/member";
import Dialog from "@/components/ForgotPassword/Dialog/index";
export default {
  name: "ForgotPassword",
  components: {
    Dialog,
  },
  data() {
    return {
      phone_exist: false,
      count_down: "",
      count_down_timer: null,
      expire_time: "",
      phone: "",
      verify_code: "",
    };
  },
  methods: {
    // 申請忘記密碼，寄送驗證碼
    GetVerifyCode() {
      ForgetPassword(this.phone).then((res) => {
        if (res.code == 200) {
          this.phone_exist = true;
          this.expire_time = res.Data.ExpireTime;
          this.count_down_timer = setInterval(() => {
            this.CountDown();
          }, 1000);
          this.CountDown();
        }
      });
    },
    // 傳送驗證碼與帳號進行驗證並重設密碼
    GetPassword() {
      ResetPassword(this.phone, this.verify_code).then((res) => {
        if (res.code == 200) {
          this.OpenDialog();
        }
      });
    },
    // 驗證成功訊息
    OpenDialog() {
      this.$refs.ConfirmDialog.Open();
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
          this.$PageInit(this, "忘記密碼 | 大力簡訊 | 商務簡訊平台");
        }
      });
    },
  },
  created() {
    this.CheckLogin();
  },
};
</script>
