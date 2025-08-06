<template src="./template.html"></template>

<script>
import { GetMemberPoint } from "@/api/member";
import { SendMessage } from "@/api/message";
import { SetCookie } from "@/common/cookie";
import DatePicker from "@/components/SMS/DatePicker/index";
import TimePicker from "@/components/SMS/TimePicker/index";
import NumberInputCard from "@/components/SMS/NumberInputCard/index";
import MessageInputCard from "@/components/SMS/MessageInputCard/index";
import WarningCard from "@/components/SMS/WarningCard/index";
export default {
  name: "SendSms",
  components: {
    DatePicker,
    TimePicker,
    NumberInputCard,
    MessageInputCard,
    WarningCard,
  },
  data() {
    return {
      phone_numbers: "",
      message_content: "",
      send_type: "now",
      send_date: new Date().Format("yyyy-MM-dd"),
      send_time: "12:00",
      send_enable: false,
    };
  },
  methods: {
    // 整理電話資料
    GetPhoneNumber() {
      const phone_result = this.$SplitAndFilterNumbers(this.phone_numbers);
      let return_data = {
        status: "success",
        same_number: phone_result.duplicate_count,
        phone_array: phone_result.number_list,
        phone_text: phone_result.number_list.join(),
      };
      return return_data;
    },
    // 發送前檢查
    ValidateData() {
      if (this.send_enable) {
        this.send_enable = false;
        let phone_result = this.GetPhoneNumber(this.phone_numbers);
        this.phone_numbers = phone_result.phone_text;

        if (this.phone_numbers == "") {
          this.$store.commit("SetDialog", {
            title: "發送失敗",
            content: "請輸入電話號碼",
            status: true,
          });
        } else if (this.message_content == "") {
          this.$store.commit("SetDialog", {
            title: "發送失敗",
            content: "請輸入簡訊內容",
            status: true,
          });
          this.send_enable = true;
        } else if (this.message_content.length > 300) {
          this.$store.commit("SetDialog", {
            title: "發送失敗",
            content: "簡訊內容超過300字，請調整後再重新送出",
            status: true,
          });
          this.send_enable = true;
        } else if (phone_result.same_number > 0) {
          this.$store.commit("SetDialog", {
            title: phone_result.same_number + "筆號碼重複",
            content:
              "您輸入的部分號碼有重複，系統已自動移除重複的號碼，請確認無誤後再次發送。",
            status: true,
          });
          this.send_enable = true;
        } else {
          this.SendMessage(phone_result);
        }
      }
    },
    // 發送訊息
    SendMessage(phone_result) {
      let send_time = "";
      this.send_type == "now"
        ? (send_time = new Date().Format("yyyy-MM-dd hh:mm:ss"))
        : (send_time = this.send_date + " " + this.send_time);

      SendMessage(
        this.message_content,
        send_time,
        phone_result.phone_array
      ).then((res) => {
        if (res.code == 200) {
          this.$store.commit("SetDialog", {
            title: "簡訊發送結果",
            content:
              "花費點數：" +
              Math.abs(res.Point.Point) +
              "點<br/>" +
              res.Point.Remark,
            status: true,
          });
          this.GetPoints();
          this.phone_numbers = "";
          this.message_content = "";
          this.send_enable = true;
        } else {
          this.$store.commit("SetDialog", {
            title: "發生錯誤",
            content: res.Msg,
            status: true,
          });
        }
      });
    },
    // 取得會員點數
    GetPoints() {
      GetMemberPoint().then((res) => {
        if (res.code == 200) {
          let user_data = this.$store.state.user_data;
          if (res.Data == null || res.Data <= 0) {
            user_data.Points = 0;
          } else {
            user_data.Points = res.Data;
          }
          this.$store.commit("SetUserData", user_data);
          SetCookie("user_data", JSON.stringify(user_data));
        }
      });
    },
  },
  created() {
    this.send_enable = true;
    this.$PageInit(this, "簡訊發送 | 大力簡訊 | 商務簡訊平台");
  },
};
</script>
