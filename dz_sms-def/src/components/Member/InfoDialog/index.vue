<template src="./template.html"></template>

<script>
export default {
  name: "InfoDialog",
  data() {
    return {
      dialog: {
        status: false,
        content: "",
        remark: "",
        send_time: "",
        phone: "",
        point: "",
      },
    };
  },
  methods: {
    Open(item) {
      this.dialog.status = true;
      this.dialog.content = item.Content;
      this.dialog.remark =
        item.MitakeRemark.split(",")[item.MitakeRemark.split(",").length - 1];
      this.dialog.send_time = item.SendTime;
      this.dialog.phone = item.Phone;
      this.dialog.point = item.Point;
    },
    Close() {
      this.dialog.status = false;
      this.dialog.content = "";
      this.dialog.remark = "";
      this.dialog.send_time = "";
      this.dialog.phone = "";
      this.dialog.point = "";
    },
  },
};
</script>