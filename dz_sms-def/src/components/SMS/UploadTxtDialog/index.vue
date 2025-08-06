<template src="./template.html"></template>

<script>
export default {
  name: "UploadTxtDialog",
  data() {
    return {
      dialog: false,
      file_name: "未上傳檔案",
      public_path: "",
    };
  },

  methods: {
    // 打開上傳號碼檔案視窗
    Open() {
      this.dialog = true;
      this.file_name = "未上傳檔案";
      this.$refs.myFile.value = "";
    },
    // 上傳檔案
    UploadFile() {
      let file = this.$refs.myFile.files[0];
      if (!file || file.type !== "text/plain") {
        this.file_name = "請上傳文字格式檔案";
        this.$refs.myFile.value = "";
        return;
      }

      let reader = new FileReader();
      reader.readAsText(file, "UTF-8");
      reader.onload = (evt) => {
        const numbers = this.$SplitAndFilterNumbers(
          evt.target.result
        ).number_list;
        this.$emit("append-number", numbers);
        this.file_name = "未上傳檔案";
        this.$refs.myFile.value = "";
        this.dialog = false;
      };
      reader.onerror = (evt) => {
        console.error(evt);
      };
    },
    // 觸發上傳檔案事件
    OpenFileUpload() {
      this.$refs.myFile.click();
    },
    // 檔案內容更新事件
    FileChange(e) {
      let file = e.target.files;

      file.length > 0
        ? (this.file_name = file[0].name)
        : (this.file_name = "未上傳檔案");
    },
  },
  created() {
    this.public_path = process.env.VUE_APP_BASEURL;
  },
};
</script>