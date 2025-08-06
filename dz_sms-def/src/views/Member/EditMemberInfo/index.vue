<template src="./template.html"></template>

<script>
import { GetMemberInfo, UpdateMemberInfo } from "@/api/member";
import TWIDDialog from "@/components/Member/TWIDDialog/";
export default {
  name: "EditMemberInfo",
  components: {
    TWIDDialog,
  },
  data() {
    return {
      user_data: {
        id: "",
        mid_check: "",
        name: "",
        phone: "",
        country: "",
        city: "",
        address: "",
        email: "",
        send_address: "",
        receiver: "",
        company_name: "",
        tax_id: "",
      },
      dialog: false,
    };
  },
  methods: {
    // 讀取會員資料
    LoadData() {
      GetMemberInfo().then((res) => {
        if (res.code == 200) {
          this.user_data.id = res.Data.MemberID;
          this.user_data.mid_check = res.Data.MIDCheck;
          this.user_data.dz_check = res.Data.DzCheck;
          this.user_data.name = res.Data.Nickname;
          this.user_data.phone = res.Data.Account;
          this.user_data.country = res.Data.Country;
          this.user_data.city = res.Data.City;
          this.user_data.address = res.Data.Address;
          this.user_data.email = res.Data.Email;
          this.user_data.send_address = res.Data.SendAddress;
          this.user_data.receiver = res.Data.Receiver;
          this.user_data.company_name = res.Data.CompanyName;
          this.user_data.tax_id = res.Data.TaxID;
        }
      });
    },
    // 更新會員資料
    UpdateData() {
      const update_data = {
        MemberID: this.user_data.id,
        Nickname: this.user_data.name,
        CompanyName: this.user_data.company_name,
        TaxID: this.user_data.tax_id,
        Email: this.user_data.email,
        Phone: this.user_data.phone,
        Country: this.user_data.country,
        City: this.user_data.city,
        Address: this.user_data.address,
        SendAddress: this.user_data.send_address,
        Receiver: this.user_data.receiver,
      };
      UpdateMemberInfo(update_data).then((res) => {
        if (res.code == 200) {
          this.$store.commit("SetDialog", {
            title: "更新成功",
            content: "已成功更新會員資料",
            status: true,
          });
          this.LoadData();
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
    validate_status() {
      if (this.user_data.mid_check == "N" && this.user_data.dz_check == "N") {
        return "尚未完成驗證，您需要通過身份驗證後才能開始發送簡訊。需要協助請來電客服05-2342888 或連結下方的大力科技官方LINE";
      } else if (
        this.user_data.mid_check == "Y" &&
        this.user_data.dz_check == "N"
      ) {
        return "MID驗證通過。等待系統查核：請撥 05-2342888 或連結下方的大力科技官方LINE，以便盡速開通。";
      } else {
        return "已完成身份驗證";
      }
    },
    validate_color() {
      if (
        this.validate_status ==
        "尚未完成驗證，您需要通過身份驗證後才能開始發送簡訊。需要協助請來電客服05-2342888 或連結下方的大力科技官方LINE"
      ) {
        return "text-red-700";
      } else if (
        this.validate_status ==
        "MID驗證通過。等待系統查核：請撥 05-2342888 或連結下方的大力科技官方LINE，以便盡速開通。"
      ) {
        return "text-yellow-600";
      } else {
        return "text-green-500";
      }
    },
  },
  created() {
    this.LoadData();
    this.$PageInit(this, "修改會員資料 | 大力簡訊 | 商務簡訊平台");
  },
};
</script>
