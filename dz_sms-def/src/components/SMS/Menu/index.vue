<template src="./template.html"></template>

<script>
export default {
  name: "SMSMenu",
  data() {
    return {
      sms_menu_data: [
        {
          title: "簡訊發送",
          list: [
            {
              name: "SendSms",
              title: "簡訊發送",
              link: "/sms/send_sms",
            },
            {
              name: "SendAdvSms",
              title: "進階參數簡訊發送",
              link: "/sms/send_adv_sms",
            },
            {
              name: "SendCycleSms",
              title: "週期性簡訊發送",
              link: "/sms/send_cycle_sms",
            },
            {
              name: "SendMMS",
              title: "MMS簡訊發送",
              link: "/sms/send_mms",
            },
          ],
        },
        {
          title: "簡訊管理",
          list: [
            {
              name: "ManageCanMessage",
              title: "罐頭簡訊管理",
              link: "/sms/manage_can_message",
            },
            {
              name: "ManageReservation",
              title: "預約簡訊管理",
              link: "/sms/manage_reservation",
            },
            {
              name: "ManageCycle",
              title: "週期性簡訊管理",
              link: "/sms/manage_cycle",
            },
          ],
        },
        {
          title: "通訊錄管理",
          list: [
            {
              name: "ManageGroup",
              title: "群組管理",
              link: "/sms/manage_group",
            },
            {
              name: "ManageContactInfo",
              title: "聯絡人管理",
              link: "/sms/manage_contact_info",
            },
            {
              name: "UploadContactInfo",
              title: "聯絡人上傳",
              link: "/sms/upload_contact_info",
            },
          ],
        },
      ],
    };
  },
};
</script>