<template src="./template.html"></template>

<script>
import { UploadDirectoryFile } from "@/api/member";
import FileInputCard from "@/components/SMS/FileInputCard/index";
export default {
  name: "UploadDirectory",
  components: {
    FileInputCard,
  },
  data() {
    return {
      send_file: [],
      file_upload_info: {
        title: "上傳檔案說明",
        content:
          '<p><a class="text-blue-500" href="' +
          process.env.VUE_APP_BASEURL +
          '通訊錄匯入範本.csv">下載範例檔</a></p><p id="isPasted">上傳的csv檔案，第一欄位為聯絡人群組</p><p>第二欄位即為聯絡人姓名</p><p>第三欄位即為聯絡人手機號碼</p><p>第四欄位即為聯絡人生日日期</p><p>第五欄位即為聯絡人備註</p><table style="width: 100%;"><tbody><tr><td style="width: 20.0000%;">群組一</td><td style="width: 20.0000%;">維大力</td><td style="width: 20.0000%;">0928371625</td><td style="width: 20.0000%;">1992-01-02</td><td style="width: 20.0000%;">客戶</td></tr><tr><td style="width: 20.0000%;">群組二<br></td><td style="width: 20.0000%;">義大利</td><td style="width: 20.0000%;">0987625362</td><td style="width: 20.0000%;">1988-02-03</td><td style="width: 20.0000%;"><br></td></tr><tr><td style="width: 20.0000%;">群組三<br></td><td style="width: 20.0000%;">水啦</td><td style="width: 20.0000%;">0982991827</td><td style="width: 20.0000%;">1996-10-22</td><td style="width: 20.0000%;">同學</td></tr></tbody></table>',
      },
    };
  },
  methods: {
    // 上傳通訊錄
    SendUpload() {
      if (this.send_file.length > 0) {
        let data = {
          csv: this.send_file[0],
        };
        UploadDirectoryFile(data).then((res) => {
          if (res.code == 200) {
            this.$store.commit("SetDialog", {
              title: "已成功匯入聯絡人",
              content: `已新增${res.Data.length}個聯絡人資料。`,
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
      }
    },
  },
  created() {
    this.$PageInit(this, "聯絡人上傳 | 大力簡訊 | 商務簡訊平台");
  },
};
</script>
