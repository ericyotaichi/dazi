<template src="./template.html"></template>

<script>
import InfoDialog from "@/components/SMS/InfoDialog/index";
export default {
  name: "FileInputCard",
  components: {
    InfoDialog,
  },
  props: {
    value: {
      require: true,
    },
    info: {},
    title: {
      require: true,
    },
  },
  data() {
    return {
      file_list: [],
      file_upload_info: {
        title: "參數檔案說明",
        content:
          '<p id="isPasted">上傳的csv檔案，第一欄位為收件人電話</p><p>第二欄位即為第一個參數</p><p>第三欄位即為第二個參數</p><p>第四欄位即為第三個參數...，以此類推。</p><p><br></p><p>簡訊內容如有包含<span style="color: rgb(209, 72, 65);">[fieldX]</span>將會被視為參數</p><p><span style="color: rgb(209, 72, 65);">[field0]</span>為第一個參數取代</p><p><span id="isPasted" style="color: rgb(209, 72, 65);">[field1]</span>為第一個參數取代</p><p><span id="isPasted" style="color: rgb(209, 72, 65);">[field2]</span>為第一個參數取代...，以此類推。</p><p>簡訊範例內容：</p><p>親愛的顧客<span id="isPasted" style="color: rgb(209, 72, 65); ">[field0]</span><span>您好！您的訂單編號</span><span id="isPasted" style="color: rgb(209, 72, 65);">[field1]</span><span>已付款成功，金額為</span><span id="isPasted" style="color: rgb(209, 72, 65);">[field2]</span><span>元。</span></p>',
      },
    };
  },
  methods: {
    // 打開資訊視窗
    OpenInfoDialog(item) {
      this.$refs.InfoDialog.Open(item);
    },
    // 觸發上傳檔案
    onChange() {
      this.file_list = [...this.$refs.file.files];
      this.$emit("input", this.file_list);
    },
    // 移除檔案
    remove(i) {
      this.file_list.splice(i, 1);
    },
    // 拖曳檔案進入狀態
    dragover(event) {
      event.preventDefault();
      if (!event.currentTarget.classList.contains("bg-blue-300")) {
        event.currentTarget.classList.remove("bg-gray-100");
        event.currentTarget.classList.add("bg-blue-300");
      }
    },
    // 拖曳檔案離開狀態
    dragleave(event) {
      event.currentTarget.classList.add("bg-gray-100");
      event.currentTarget.classList.remove("bg-blue-300");
    },
    // 拖曳檔案放下動作
    drop(event) {
      event.preventDefault();
      this.$refs.file.files = event.dataTransfer.files;
      this.onChange();
      event.currentTarget.classList.add("bg-gray-100");
      event.currentTarget.classList.remove("bg-blue-300");
    },
  },
};
</script>