<template src="./template.html"></template>

<script>
import { GetProductData, CreateTradeData } from "@/api/member";
export default {
  name: "BuyPoints",
  data() {
    return {
      program_data: [],
      payment: [
        {
          id: "Credit",
          title: "(全球) 信用卡/銀聯卡",
          cost: "3%",
          eval: "*1.028",
        },

        {
          id: "CVS",
          title: "(台灣限定使用) 超商代碼繳款(7-11/全家/萊爾富/OK)",
          cost: "28元",
          eval: "+28",
        },
        {
          id: "ATM",
          title: "(台灣限定使用) ATM 轉帳",
          cost: "1%",
          eval: "*1.01",
        },
      ],
      active_payment: "ATM",
      active_program: 1,
      show_tax_program: false,
      dialog: false,
      loading: false,
    };
  },
  methods: {
    // 取得購買方案資料
    LoadData() {
      GetProductData().then((res) => {
        if (res.code == 200) {
          let tmp_program_data = res.Data;
          // 依照方案排序值整理排序
          tmp_program_data = tmp_program_data.sort(function (a, b) {
            return a.Seq - b.Seq;
          });

          tmp_program_data.forEach((item) => {
            this.program_data.push({
              id: item.ProductID, //方案編號
              title: item.Title, //方案標題
              points: item.Point, //方案包含點數
              price: item.Price, //方案價錢
              include_tax: this.$StringToBoolean(item.includeTax), //方案是否含稅
              payment: item.allowPayment.split(","), //方案允許的付款方式
            });
          });
          // 預設選取第一個方案
          this.active_program = this.program_data.filter(
            (item) => item.include_tax == false
          )[0].id;
        }
      });
    },
    // 建立購買訂單
    SendOrder() {
      this.loading = true;
      CreateTradeData(this.active_payment, this.active_program).then((res) => {
        if (res.code == 200) {
          let form = res.Pay;
          document.body.insertAdjacentHTML("afterend", form);
          document.getElementById("newebpay-form").submit();
        } else {
          this.loading = false;
          this.$store.commit("SetDialog", {
            status: true,
            title: "發生錯誤",
            content: res.Msg,
          });
        }
      });
    },
    // 檢查帳號是否通過MID驗證
    CheckValidate() {
      if (this.user_data.DzCheck == "Y" && this.user_data.MIDCheck == "Y") {
        this.dialog = true;
      } else {
        this.$store.commit("SetDialog", {
          title: "發生錯誤",
          content: "請先前往會員中心完成帳號驗證，才能購買點數與發送訊息",
          status: true,
        });
      }
    },
  },
  created() {
    this.LoadData();
    this.$PageInit(this, "點數儲值 | 大力簡訊 | 商務簡訊平台");
  },
  computed: {
    pay_fee() {
      if (this.program_data.length <= 0) {
        return 0;
      } else {
        let price = this.program_data.filter(
          (program) => program.id == this.active_program
        )[0].price;
        let fee_count = this.payment.filter(
          (pay) => pay.id == this.active_payment
        )[0].eval;

        return Math.ceil(eval(price + fee_count)) - parseInt(price);
      }
    },
    user_data() {
      return this.$store.state.user_data;
    },
  },
  watch: {
    active_program() {
      let program = this.program_data.filter(
        (item) => item.id == this.active_program
      );
      if (program.length > 0) {
        program = program[0];
        this.active_payment = program.payment[0];
      }
    },
  },
};
</script>
