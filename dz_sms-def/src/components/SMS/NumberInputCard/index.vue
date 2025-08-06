<template src="./template.html"></template>

<script>
import InfoDialog from "@/components/SMS/InfoDialog/index";
import DirectoryDialog from "@/components/SMS/DirectoryDialog/index";
import UploadTxtDialog from "@/components/SMS/UploadTxtDialog/index";
export default {
  name: "NumberInputCard",
  props: {
    value: {
      type: String,
      require: true,
    },
  },
  components: {
    InfoDialog,
    DirectoryDialog,
    UploadTxtDialog,
  },
  data() {
    return {
      phone_info: {
        title: "輸入說明",
        content:
          '<p id="isPasted">收件人手機號碼可一次輸入多筆，請依照以下格式</p><p><strong>&nbsp; 1.使用半形逗點分隔：</strong></p><p style="margin-left: 20px;">0912345678,0987654321</p><p id="isPasted"><strong>&nbsp; 2.使用換行分隔：</strong></p><p style="margin-left: 20px;">0912345678</p><p style="margin-left: 20px;">0987654321</p><p>電話號碼僅限使用<span id="isPasted">數字</span>0~9，請勿使用括號、減號、加號等特殊符號。</p>',
      },
      country_info: {
        title: "國際簡訊說明",
        content:
          '<p>各國國碼參考:</p><p>台灣門號: <span style="color: rgb(44, 130, 201);">09</span>12345XXX(共10碼)<br>大陸門號: <span style="color: rgb(44, 130, 201);">135</span>XXXXX123(共11碼)<br>香港門號: <span style="color: rgb(44, 130, 201);">54</span>XXX123(共8碼)<br>澳門門號: <span style="color: rgb(44, 130, 201);">85366</span>XXX123(共11碼)<br>日本門號: <span style="color: rgb(44, 130, 201);">8190</span>XXXXX123(共12碼)<br>馬來西亞門號: <span style="color: rgb(44, 130, 201);">6012</span>XXXX123(共11或12碼)<br>越南門號: <span style="color: rgb(44, 130, 201);">8412</span>XXXX123(共11或12碼)<br>印尼門號: <span style="color: rgb(44, 130, 201);">628123</span>XXX123(共12或13碼)<br>泰國門號: <span style="color: rgb(44, 130, 201);">668123</span>XX123(共11碼)<br>印度門號: <span style="color: rgb(44, 130, 201);">917123</span>XXX123(共12碼)<br>澳洲門號: <span style="color: rgb(44, 130, 201);">614123</span>XX123(共11碼)<br>新加坡門號: <span style="color: rgb(44, 130, 201);">658123</span>X123(共10碼)<br>菲律賓門號: <span style="color: rgb(44, 130, 201);">6397</span>XXXXX123(共12碼)<br>阿拉伯聯合大公國門號: <span style="color: rgb(44, 130, 201);">9715</span>XXXXX123(共12碼)<br>柬埔寨門號: <span style="color: rgb(44, 130, 201);">8551</span>XXXX123(共11碼或12碼)<br>美國門號: <span style="color: rgb(44, 130, 201);">001</span>XXXXXXX123(共13碼)<br>加拿大門號: <span style="color: rgb(44, 130, 201);">001</span>XXXXXXX123(共13碼)</p><p>韓國門號: <span style="color: rgb(44, 130, 201);">82112</span>XXXX123(共11或12碼)</p><p>請注意，<span style="color: rgb(44, 130, 201);">澳門/日本/馬來西亞/越南/印尼/泰國/印度/澳洲/新加坡/菲律賓/阿拉伯聯合大公國/柬埔寨/美國/加拿大/韓國/英國</span>門號前須加上國際碼<span style="color: rgb(235, 107, 86);">853/81/60/84/62/66/91/61/65/63/971/855/001/001/821/44</span></p>',
      },
    };
  },
  methods: {
    // 打開資訊視窗
    OpenInfoDialog(item) {
      this.$refs.InfoDialog.Open(item);
    },
    // 打開通訊錄視窗
    OpenDirectoryDialog() {
      this.$refs.DirectoryDialog.Open();
    },
    // 打開上傳號碼視窗
    OpenUploadTxtDialog() {
      this.$refs.UploadTxtDialog.Open();
    },
    // 新增號碼至目前號碼陣列
    AppendNumber(numbers) {
      let phone_numbers = this.value;
      // 將字串分割為電話號碼陣列
      phone_numbers = this.$SplitAndFilterNumbers(phone_numbers).number_list;
      // 檢查號碼不重複後新增至電話號碼陣列
      numbers.forEach((phone) => {
        if (phone_numbers.indexOf(phone) == -1) {
          phone_numbers.push(phone);
        }
      });
      // 將電話號碼陣列重新轉換為字串，用逗點分隔號碼
      this.ChangeData(phone_numbers.join());
    },
    // 更新號碼陣列
    ChangeData(val) {
      this.$emit("input", val);
    },
    // Tab空格
    AddTab(e) {
      if (e.keyCode == 9) {
        e.preventDefault();
        this.$emit("input", this.value + "\t");
      }
    },
  },
};
</script>