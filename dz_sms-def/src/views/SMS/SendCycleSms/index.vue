<template src="./template.html"></template>

<script>
import { GetMemberPoint } from "@/api/member";
import { SendScheduleMessage } from "@/api/message";
import { SetCookie } from "@/common/cookie";
import DatePicker from "@/components/SMS/DatePicker/index";
import TimePicker from "@/components/SMS/TimePicker/index";
import CycleSettingCard from "@/components/SMS/CycleSettingCard/index";
import NumberInputCard from "@/components/SMS/NumberInputCard/index";
import MessageInputCard from "@/components/SMS/MessageInputCard/index";
import WarningCard from "@/components/SMS/WarningCard/index";
export default {
  name: "SendCycleSms",
  components: {
    DatePicker,
    TimePicker,
    CycleSettingCard,
    NumberInputCard,
    MessageInputCard,
    WarningCard,
  },
  data() {
    return {
      phone_numbers: "",
      message_content: "",
      end_date: new Date().Format("yyyy-MM-dd"),
      send_time: "12:00",
      cycle_setting: {
        send_type: "cycle_days",
        cycle_days: "不含六日",
        cycle_weeks: "星期日",
        cycle_months: "01",
        cycle_years_month: "01",
        cycle_years_day: "01",
      },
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
      const phone_result = this.GetPhoneNumber(this.phone_numbers);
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
      } else if (this.message_content.length > 300) {
        this.$store.commit("SetDialog", {
          title: "發送失敗",
          content: "簡訊內容超過300字，請調整後再重新送出",
          status: true,
        });
      } else if (phone_result.same_number > 0) {
        this.$store.commit("SetDialog", {
          title: phone_result.same_number + "筆號碼重複",
          content:
            "您輸入的部分號碼有重複，系統已自動移除重複的號碼，請確認無誤後再次發送。",
          status: true,
        });
      } else {
        this.SendMessage(phone_result);
      }
    },
    // 發送訊息
    SendMessage(phone_result) {
      const cycle_format = this.FormatCycleTime();
      const data = {
        Content: this.message_content,
        MessageType: "N",
        Phone: phone_result.phone_array,
        Title: "週期性發送",
        Type: cycle_format.Type,
        Attr: cycle_format.Attr,
        Time: this.send_time + ":00",
        EndDate: new Date(this.end_date).Format("yyyy-MM-dd"),
      };
      SendScheduleMessage(data).then((res) => {
        if (res.code == 200) {
          this.$store.commit("SetDialog", {
            title: "發送結果",
            content: `已成功預約${res.Data.Phone.split(",").length}封訊息，${
              res.kickPhone.length
            }封號碼不正確。`,
            status: true,
          });
          this.GetPoints();
          this.phone_numbers = "";
          this.message_content = "";
        } else {
          this.$store.commit("SetDialog", {
            title: "發生錯誤",
            content: res.Msg,
            status: true,
          });
        }
      });
    },
    // 取得發送週期的日期格式
    FormatCycleTime() {
      let type = "W";
      let attr = [];
      let send_type = this.cycle_setting.send_type;
      let week_array = {
        星期一: 1,
        星期二: 2,
        星期三: 3,
        星期四: 4,
        星期五: 5,
        星期六: 6,
        星期日: 7,
      };
      if (
        send_type == "cycle_days" &&
        this.cycle_setting.cycle_days == "不含六日"
      ) {
        type = "W";
        attr = [1, 2, 3, 4, 5];
      } else if (
        send_type == "cycle_days" &&
        this.cycle_setting.cycle_days != "不含六日"
      ) {
        type = "W";
        attr = [1, 2, 3, 4, 5, 6, 7];
      } else if (send_type == "cycle_weeks") {
        type = "W";
        attr = [week_array[this.cycle_setting.cycle_weeks]];
      } else if (send_type == "cycle_months") {
        type = "M";
        attr = [parseInt(this.cycle_setting.cycle_months)];
      } else if (send_type == "cycle_years") {
        type = "Y";
        attr = [
          this.cycle_setting.cycle_years_month +
            "-" +
            this.cycle_setting.cycle_years_day,
        ];
      }

      return { Type: type, Attr: attr };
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
    this.$PageInit(this, "週期性簡訊發送 | 大力簡訊 | 商務簡訊平台");
  },
};
</script>
