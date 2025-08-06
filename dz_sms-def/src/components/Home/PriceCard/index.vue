<template src="./template.html"></template>

<script>
export default {
  name: "HomePriceCard",
  data() {
    return {
      price_data: [
        {
          title: "金融 / 融資 / 借貸",
          type: "特別條件",
          color: "bg-blue-600",
          content: "( 針對 有需求的群眾 )",
          message_price: [
            {
              title: "3,000 ~ 29,999通",
              content: "1.5元 / 通"
            },
            {
              title: "30,000 ~ 49,999通",
              content: "1.4元 / 通"
            },
            {
              title: "50,000通以上",
              content: "1.3元 / 通"
            }
          ]
        },
        {
          title: "一般產業",
          type: "基本條件",
          color: "bg-blue-200",
          content: "(性別、年齡、帳寄地址)",
          message_price: [
            {
              title: "3,000 ~ 29,999通",
              content: "1.5元 / 通"
            },
            {
              title: "30,000 ~ 49,999通",
              content: "1.4元 / 通"
            },
            {
              title: "50,000通以上",
              content: "1.3元 / 通"
            }
          ]
        },
        {
          title: "一般產業",
          type: "特殊條件",
          color: "bg-blue-200",
          content: "(性別、年齡、帳寄地址、特別條件篩選)",
          message_price: [
            {
              title: "3,000 ~ 29,999通",
              content: "2.0元 / 通"
            },
            {
              title: "30,000 ~ 49,999通",
              content: "1.9元 / 通"
            },
            {
              title: "50,000通以上",
              content: "1.7元 / 通"
            }
          ]
        },
        {
          title: "建案",
          type: "基本條件",
          color: "bg-blue-300",
          content: "(性別、年齡、帳寄地址)",
          message_price: [
            {
              title: "3,000 ~ 29,999通",
              content: "1.5元 / 通"
            },
            {
              title: "30,000 ~ 49,999通",
              content: "1.4元 / 通"
            },
            {
              title: "50,000通以上",
              content: "1.3元 / 通"
            }
          ]
        },
        {
          title: "建案",
          type: "特殊條件",
          color: "bg-blue-300",
          content: "(性別、年齡、帳寄地址、特別條件篩選)",
          message_price: [
            {
              title: "3,000 ~ 29,999通",
              content: "1.8元 / 通"
            },
            {
              title: "30,000 ~ 49,999通",
              content: "1.6元 / 通"
            },
            {
              title: "50,000通以上",
              content: "1.4元 / 通"
            }
          ]
        }
      ]
    }
  },
  methods: {},
  created() { }
}
</script>