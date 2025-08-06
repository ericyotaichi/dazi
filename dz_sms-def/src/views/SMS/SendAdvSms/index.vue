<template src="./template.html"></template>

<script>
import { SendAttrServiceApply } from "@/api/application";
import { GetMemberPoint } from "@/api/member";
import { SetCookie } from "@/common/cookie";
import { SendAdvSMSData } from "@/api/message";
import DatePicker from "@/components/SMS/DatePicker/index";
import TimePicker from "@/components/SMS/TimePicker/index";
import MessageInputCard from "@/components/SMS/MessageInputCard/index";
import WarningCard from "@/components/SMS/WarningCard/index";
import FileInputCard from "@/components/SMS/FileInputCard/index";
export default {
  name: "SendAdvSms",
  components: {
    DatePicker,
    TimePicker,
    MessageInputCard,
    WarningCard,
    FileInputCard,
  },
  data() {
    return {
      phone_numbers: "",
      message_content: "",
      send_type: "now",
      send_date: new Date().Format("yyyy-MM-dd"),
      send_time: "12:00",
      send_file: [],
      file_upload_info: {
        title: "參數檔案說明",
        content:
          '<p><a class="text-blue-500" href="https://sms-dz1952888.com/example.csv">下載範例檔</a></p><p style="color: rgb(209, 72, 65);">* csv檔請使用BIG-5編碼 *</p><p id="isPasted">上傳的csv檔案，第一欄位為收件人電話</p><p>第二欄位即為第一個參數</p><p>第三欄位即為第二個參數</p><p>第四欄位即為第三個參數...，以此類推。</p><p><br></p><p>簡訊內容如有包含<span style="color: rgb(209, 72, 65);">[fieldX]</span>將會被視為參數</p><p><span style="color: rgb(209, 72, 65);">[field0]</span>為第一個參數取代</p><p><span id="isPasted" style="color: rgb(209, 72, 65);">[field1]</span>為第一個參數取代</p><p><span id="isPasted" style="color: rgb(209, 72, 65);">[field2]</span>為第一個參數取代...，以此類推。</p><p>簡訊範例內容：</p><p>親愛的顧客<span id="isPasted" style="color: rgb(209, 72, 65); ">[field0]</span><span>您好！您的訂單編號</span><span id="isPasted" style="color: rgb(209, 72, 65);">[field1]</span><span>已付款成功，金額為</span><span id="isPasted" style="color: rgb(209, 72, 65);">[field2]</span><span>元。</span></p>',
      },
      content_info: {
        title: "參數訊息說明",
        content:
          '<p>簡訊內容如有包含<span style="color: rgb(209, 72, 65);">[fieldX]</span>將會被視為參數</p><p><span style="color: rgb(209, 72, 65);">[field0]</span>為第一個參數取代</p><p><span id="isPasted" style="color: rgb(209, 72, 65);">[field1]</span>為第一個參數取代</p><p><span id="isPasted" style="color: rgb(209, 72, 65);">[field2]</span>為第一個參數取代...，以此類推。</p><p>簡訊範例內容：</p><p>親愛的顧客<span id="isPasted" style="color: rgb(209, 72, 65); ">[field0]</span><span>您好！您的訂單編號</span><span id="isPasted" style="color: rgb(209, 72, 65);">[field1]</span><span>已付款成功，金額為</span><span id="isPasted" style="color: rgb(209, 72, 65);">[field2]</span><span>元。</span></p>',
      },
    };
  },
  methods: {
    // 發送前檢查
    ValidateData() {
      if (this.message_content == "") {
        this.$store.commit("SetDialog", {
          title: "發送失敗",
          content: "請輸入簡訊內容",
          status: true,
        });
      } else if (this.message_content.length > 300) {
        this.$store.commit("SetDialog", {
          title: "發送失敗",
          content: "簡訊內容超過300字，請調整後再重新送出",
          status: true,
        });
      } else if (this.send_file.length <= 0) {
        this.$store.commit("SetDialog", {
          title: "發送失敗",
          content: "請上傳參數檔案",
          status: true,
        });
      } else {
        this.SendMessage();
      }
    },
    // 發送訊息
    SendMessage() {
      let send_data = {
        Content: this.message_content,
        SendTime: "",
        csv: this.send_file[0],
      };

      this.send_type == "now"
        ? (send_data.SendTime = new Date().Format("yyyy-MM-dd hh:mm:ss"))
        : (send_data.SendTime = this.send_date + " " + this.send_time);

      SendAdvSMSData(send_data).then((res) => {
        if (res.code == 200) {
          this.SetSendResult(res);
        } else {
          this.$store.commit("SetDialog", {
            title: "發生錯誤",
            content: res.Msg,
            status: true,
          });
        }
      });
    },
    // 顯示發送結果
    SetSendResult(data) {
      let success_count = 0;
      let failed_count = 0;
      Object.keys(data).forEach((item) => {
        if (item != "code") {
          data[item].Point.Point < 0
            ? (success_count += 1)
            : (failed_count += 1);
        }
      });
      this.$store.commit("SetDialog", {
        title: "簡訊發送結果",
        content:
          "花費點數：" +
          Math.abs(success_count) +
          "點<br/>" +
          `成功發送${success_count}封，${failed_count}封發送失敗。`,
        status: true,
      });
      this.GetPoints();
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
    // 發送申請信件
    SendAdvOrder() {
      SendAttrServiceApply().then((res) => {
        if (res.code == 200) {
          this.$store.commit("SetDialog", {
            title: "已提出申請",
            content: "已成功提出申請，我們將會盡快請專人與您聯絡",
            status: true,
          });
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
  computed: {
    user_data() {
      return this.$store.state.user_data;
    },
  },
  created() {
    this.$PageInit(this, "進階參數簡訊發送 | 大力簡訊 | 商務簡訊平台");
  },
};
</script>
