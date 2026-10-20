<?php if (!defined('ROOT_PATH')){exit('No Permission');} ?>

<script src="<?=$this->js('devexpress-web-14.1/js/globalize.min', true)?>"></script>
<script src="<?=$this->js('devexpress-web-14.1/js/dx.chartjs', true)?>"></script>

<!-- Imported styles on this page -->
<!-- <link rel="stylesheet" href="<?=$this->font('linecons/css/linecons', true)?>">
<link rel="stylesheet" href="<?=$this->font('meteocons/css/meteocons', true)?>"> -->

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Document</title>
   <!--  <link rel="stylesheet" type="text/css" href="./common.css" />
    <link rel="stylesheet" type="text/css" href="./index.css" /> -->
    <style type="text/css">
        body * {
          box-sizing: border-box;
        }
        body {
          font-family: PingFangSC-Regular, Roboto, Helvetica Neue, Helvetica, Tahoma,
            Arial, PingFang SC-Light, Microsoft YaHei;
        }
        button {
          margin: 0;
          padding: 0;
          border: 1px solid transparent;
          outline: none;
          background-color: transparent;
        }

        button:active {
          opacity: 0.6;
        }
        .current{
          border-bottom: 4px solid #3A85FF;
        }
        .flex-col {
          display: flex;
          flex-direction: column;
        }
        .flex-row {
          display: flex;
          flex-direction: row;
        }
        .page {
  z-index: 1;
  position: relative;
  width: 1158px;
  height: 1403px;
  overflow: hidden;
}

.section1 {
  z-index: 2;
  height: 1403px;
  background-color: rgba(247, 248, 250, 1);
  width: 1158px;
  justify-content: center;
  align-items: flex-end;
  padding-right: 18px;
}

.mod1 {
  z-index: auto;
  width: 1118px;
  height: 1351px;
}

.layer1 {
  z-index: auto;
  width: 1116px;
  height: 90px;
  justify-content: space-between;
}

.section2 {
  z-index: 3;
  height: 90px;
  background-color: rgba(255, 255, 255, 1);
  width: 272px;
  justify-content: flex-end;
}

.main1 {
  z-index: auto;
  width: 272px;
  height: 71px;
}

.main2 {
  z-index: auto;
  width: 96px;
  height: 20px;
  margin-left: 21px;
  justify-content: space-between;
}

.mod2 {
  z-index: 260;
  width: 10px;
  height: 10px;
  border-radius: 50%;
  /*background: url(https://lanhu.oss-cn-beijing.aliyuncs.com/SketchPngc3ded468654290144abc293565957bd3e11ad3da7f6f3cc176aa4530f63fa506) -2px -2px
    no-repeat;*/
  margin-top: 5px;
}

.info1 {
  z-index: 183;
  width: 70px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 14px;
  line-height: 20px;
  text-align: center;
}

.main3 {
  z-index: auto;
  width: 211px;
  height: 25px;
  margin: 7px 0 0 47px;
}

.word1 {
  z-index: 190;
  width: 44px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 18px;
  font-family: PingFang-SC-Bold;
  line-height: 25px;
  text-align: left;
}

.word2 {
  z-index: 253;
  width: 30px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 10px;
  line-height: 14px;
  text-align: left;
  margin: 5px 0 0 71px;
}

.icon1 {
  z-index: 264;
  width: 11px;
  height: 7px;
  margin: 9px 0 0 10px;
}

.info2 {
  z-index: 252;
  width: 35px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 14px;
  line-height: 20px;
  text-align: left;
  margin: 2px 0 0 10px;
}

.main4 {
  z-index: 179;
  width: 272px;
  height: 4px;
  background-color: rgba(58, 133, 255, 1);
  align-self: center;
  margin-top: 15px;
}

.section3 {
  z-index: 176;
  height: 90px;
  background-color: rgba(255, 255, 255, 1);
  width: 272px;
  justify-content: flex-end;
}

.layer2 {
  z-index: auto;
  width: 272px;
  height: 71px;
}

.bd1 {
  z-index: auto;
  width: 134px;
  height: 20px;
  margin-left: 21px;
  justify-content: space-between;
}

.section4 {
  z-index: 261;
  width: 10px;
  height: 10px;
  border-radius: 50%;
  /*background: url(https://lanhu.oss-cn-beijing.aliyuncs.com/SketchPng9240b430dce1915d949da3374c547e66fdc6f07f5e4d5d3a8c6949218db3f189) -2px -2px
    no-repeat;*/
  margin-top: 5px;
}

.word3 {
  z-index: 187;
  width: 108px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 14px;
  line-height: 20px;
  text-align: left;
}

.bd2 {
  z-index: auto;
  width: 211px;
  height: 25px;
  margin: 7px 0 0 47px;
}

.word4 {
  z-index: 249;
  width: 70px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 18px;
  font-family: PingFang-SC-Bold;
  line-height: 25px;
  text-align: left;
}

.info3 {
  z-index: 254;
  width: 30px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 10px;
  line-height: 14px;
  text-align: left;
  margin: 5px 0 0 45px;
}

.icon2 {
  z-index: 265;
  width: 11px;
  height: 7px;
  margin: 9px 0 0 10px;
}

.txt1 {
  z-index: 257;
  width: 35px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 14px;
  line-height: 20px;
  text-align: left;
  margin: 2px 0 0 10px;
}

.bd3 {
  z-index: 180;
  width: 272px;
  height: 4px;
  background-color: rgba(109, 116, 255, 1);
  align-self: center;
  margin-top: 15px;
}

.section5 {
  z-index: 177;
  height: 90px;
  background-color: rgba(255, 255, 255, 1);
  width: 272px;
  justify-content: flex-end;
}

.bd4 {
  z-index: auto;
  width: 272px;
  height: 71px;
}

.box1 {
  z-index: auto;
  width: 110px;
  height: 20px;
  margin-left: 21px;
  justify-content: space-between;
}

.mod3 {
  z-index: 262;
  width: 10px;
  height: 10px;
  border-radius: 50%;
  /*background: url(https://lanhu.oss-cn-beijing.aliyuncs.com/SketchPngaa2498c6b2a9f641a8b1603460ca2fc89fae741316b609831ff75619669d342d) -2px -2px
    no-repeat;*/
  margin-top: 5px;
}

.txt2 {
  z-index: 188;
  width: 84px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 14px;
  line-height: 20px;
  text-align: left;
}

.box2 {
  z-index: auto;
  width: 210px;
  height: 25px;
  margin: 7px 0 0 47px;
}

.info4 {
  z-index: 250;
  width: 22px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 18px;
  font-family: PingFang-SC-Bold;
  line-height: 25px;
  text-align: left;
}

.word5 {
  z-index: 255;
  width: 30px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 10px;
  line-height: 14px;
  text-align: left;
  margin: 5px 0 0 92px;
}

.icon3 {
  z-index: 266;
  width: 11px;
  height: 7px;
  margin: 9px 0 0 10px;
}

.word6 {
  z-index: 258;
  width: 35px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 14px;
  line-height: 20px;
  text-align: left;
  margin: 2px 0 0 10px;
}

.box3 {
  z-index: 181;
  width: 272px;
  height: 4px;
  background-color: rgba(71, 215, 223, 1);
  align-self: center;
  margin-top: 15px;
}

.section6 {
  z-index: 178;
  height: 90px;
  background-color: rgba(255, 255, 255, 1);
  width: 272px;
  justify-content: flex-end;
}

.layer3 {
  z-index: auto;
  width: 272px;
  height: 71px;
}

.bd5 {
  z-index: auto;
  width: 162px;
  height: 20px;
  margin-left: 21px;
  justify-content: space-between;
}

.bd6 {
  z-index: 263;
  width: 10px;
  height: 10px;
  border-radius: 50%;
  /*background: url(https://lanhu.oss-cn-beijing.aliyuncs.com/SketchPng95ba6b75dfecf2563cb774f721f652fc099ef2e0f4cff514d561b5a10f746b29) -2px -2px
    no-repeat;*/
  margin-top: 5px;
}

.info5 {
  z-index: 189;
  width: 136px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 14px;
  line-height: 20px;
  text-align: left;
}

.bd7 {
  z-index: auto;
  width: 210px;
  height: 25px;
  margin: 7px 0 0 47px;
}

.word7 {
  z-index: 251;
  width: 59px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 18px;
  font-family: PingFang-SC-Bold;
  line-height: 25px;
  text-align: left;
}

.word8 {
  z-index: 256;
  width: 30px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 10px;
  line-height: 14px;
  text-align: left;
  margin: 5px 0 0 55px;
}

.icon4 {
  z-index: 267;
  width: 11px;
  height: 7px;
  margin: 9px 0 0 10px;
}

.txt3 {
  z-index: 259;
  width: 35px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 14px;
  line-height: 20px;
  text-align: left;
  margin: 2px 0 0 10px;
}

.bd8 {
  z-index: 182;
  width: 272px;
  height: 4px;
  background-color: rgba(255, 173, 96, 1);
  align-self: center;
  margin-top: 15px;
}

.layer4 {
  z-index: auto;
  width: 1116px;
  height: 121px;
  margin-top: 24px;
  justify-content: space-between;
}

.box4 {
  z-index: 4;
  height: 121px;
  background-color: rgba(255, 255, 255, 1);
  width: 363px;
  justify-content: center;
  align-items: flex-start;
  padding-left: 40px;
}

.layer5 {
  z-index: auto;
  width: 188px;
  height: 60px;
  justify-content: space-between;
}

.img1 {
  z-index: 268;
  width: 58px;
  height: 58px;
  margin-top: 2px;
}

.outer1 {
  z-index: auto;
  width: 92px;
  height: 60px;
}

.word9 {
  z-index: 184;
  width: 80px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 14px;
  line-height: 20px;
  text-align: left;
  align-self: flex-start;
}

.word10 {
  z-index: 191;
  width: 92px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 18px;
  font-family: PingFang-SC-Bold;
  line-height: 25px;
  text-align: left;
  align-self: center;
  margin-top: 15px;
}

.box5 {
  z-index: 174;
  height: 121px;
  background-color: rgba(255, 255, 255, 1);
  width: 364px;
  justify-content: center;
  align-items: flex-start;
  padding-left: 48px;
}

.bd9 {
  z-index: auto;
  width: 176px;
  height: 60px;
  justify-content: space-between;
}

.img2 {
  z-index: 296;
  width: 58px;
  height: 58px;
  margin-top: 2px;
}

.layer6 {
  z-index: auto;
  width: 80px;
  height: 60px;
}

.info6 {
  z-index: 185;
  width: 80px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 14px;
  line-height: 20px;
  text-align: left;
  align-self: center;
}

.word11 {
  z-index: 247;
  width: 54px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 18px;
  font-family: PingFang-SC-Bold;
  line-height: 25px;
  text-align: left;
  align-self: flex-start;
  margin-top: 15px;
}

.box6 {
  z-index: 175;
  height: 121px;
  background-color: rgba(255, 255, 255, 1);
  width: 363px;
  justify-content: center;
  align-items: flex-start;
  padding-left: 46px;
}

.main5 {
  z-index: auto;
  width: 176px;
  height: 60px;
  justify-content: space-between;
}

.img3 {
  z-index: 312;
  width: 58px;
  height: 58px;
  margin-top: 2px;
}

.layer7 {
  z-index: auto;
  width: 80px;
  height: 60px;
}

.txt4 {
  z-index: 186;
  width: 80px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 14px;
  line-height: 20px;
  text-align: left;
  align-self: center;
}

.word12 {
  z-index: 248;
  width: 65px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 18px;
  font-family: PingFang-SC-Bold;
  line-height: 25px;
  text-align: left;
  align-self: flex-start;
  margin-top: 15px;
}

.layer8 {
  z-index: auto;
  width: 1118px;
  height: 121px;
  margin-top: 23px;
  justify-content: space-between;
}

.group1 {
  z-index: 5;
  height: 180px;
  /*background: url(https://lanhu.oss-cn-beijing.aliyuncs.com/SketchPng502ea222eb658d64c427d792283379741142f08c473c3fc1f5260c55eef90c47)
  100% no-repeat;*/
  width: 24%;
    background-color: #488ae4;
}

.bd10 {
  z-index: auto;
  width: 87px;
  height: 20px;
  justify-content: space-between;
  margin: 29px 0 0 37px;
}

.word13 {
  z-index: 64;
  width: 70px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(255, 255, 255, 1);
  font-size: 14px;
  line-height: 20px;
  text-align: left;
}

.icon5 {
  z-index: 68;
  width: 5px;
  height: 9px;
  margin-top: 5px;
}

.bd11 {
  z-index: auto;
  width: 28px;
  height: 32px;
  margin: 11px 0 0 37px;
}

.word14 {
  z-index: 60;
  width: 28px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(255, 255, 255, 1);
  font-size: 23px;
  font-family: PingFang-SC-Bold;
  line-height: 32px;
  text-align: left;
}

.group2 {
  z-index: 35;
  height: 180px;
/*  background: url(https://lanhu.oss-cn-beijing.aliyuncs.com/SketchPng7e538efb4ca0cd3130d1c417581c23742dc4aab47bb54bcd2c60f9a5119dfdd6)
   100% no-repeat;*/
  width: 24%;
    background-color: #6f74ff;
}

.layer9 {
  z-index: auto;
  width: 101px;
  height: 20px;
  justify-content: space-between;
  margin: 29px 0 0 37px;
}

.txt5 {
  z-index: 66;
  width: 84px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(255, 255, 255, 1);
  font-size: 14px;
  line-height: 20px;
  text-align: left;
}

.label1 {
  z-index: 69;
  width: 5px;
  height: 9px;
  margin-top: 5px;
}

.layer10 {
  z-index: auto;
  width: 14px;
  height: 32px;
  margin: 11px 0 0 37px;
}

.info7 {
  z-index: 62;
  width: 14px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(255, 255, 255, 1);
  font-size: 23px;
  font-family: PingFang-SC-Bold;
  line-height: 32px;
  text-align: left;
}

.group3 {
  z-index: 14;
  height: 180px;
/*  background: url(https://lanhu.oss-cn-beijing.aliyuncs.com/SketchPng4bbeca5c02c1243af3f15a8abff8763ca4d65a27aa1cdbd49f20fb7fa07ed7bb)*!
    100% no-repeat; background: url(https://lanhu.oss-cn-beijing.aliyuncs.com/SketchPng4bbeca5c02c1243af3f15a8abff8763ca4d65a27aa1cdbd49f20fb7fa07ed7bb)
    100% no-repeat;*/
  width: 24%;
    background-color: #ffba00;
}

.group4 {
  z-index: auto;
  width: 59px;
  height: 20px;
  justify-content: space-between;
  margin: 29px 0 0 37px;
}

.word15 {
  z-index: 65;
  width: 42px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(255, 255, 255, 1);
  font-size: 14px;
  font-size: 14px;
  line-height: 20px;
  text-align: left;
}

.label2 {
  z-index: 70;
  width: 5px;
  height: 9px;
  margin-top: 5px;
}

.group5 {
  z-index: auto;
  width: 28px;
  height: 32px;
  margin: 11px 0 0 38px;
}

.txt6 {
  z-index: 61;
  width: 28px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(255, 255, 255, 1);
  font-size: 23px;
  font-family: PingFang-SC-Bold;
  line-height: 32px;
  text-align: left;
}

.group6 {
  z-index: 48;
  height: 180px;
  100% no-repeat;
  width: 24%;
    background-color: #48c3e4;
}

.layer11 {
  z-index: auto;
  width: 87px;
  height: 20px;
  justify-content: space-between;
  margin: 29px 0 0 37px;
}

.word16 {
  z-index: 67;
  width: 70px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(255, 255, 255, 1);
  font-size: 14px;
  line-height: 20px;
  text-align: left;
}

.label3 {
  z-index: 71;
  width: 5px;
  height: 9px;
  margin-top: 5px;
}

.layer12 {
  z-index: auto;
  width: 14px;
  height: 32px;
  margin: 11px 0 0 37px;
}

.txt7 {
  z-index: 63;
  width: 14px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(255, 255, 255, 1);
  font-size: 23px;
  font-family: PingFang-SC-Bold;
  line-height: 32px;
  text-align: left;
}

.layer13 {
  z-index: auto;
  width: 1116px;
  height: 121px;
  margin-top: 22px;
  justify-content: space-between;
}

.mod4 {
  z-index: 73;
  height: 121px;
  background-color: rgba(255, 255, 255, 1);
  width: 363px;
  justify-content: center;
  align-items: flex-end;
  padding-right: 68px;
}

.box7 {
  z-index: auto;
  width: 224px;
  height: 85px;
}

.group7 {
  z-index: auto;
  width: 40px;
  height: 84px;
}

.label4 {
  z-index: 76;
  width: 26px;
  height: 33px;
  align-self: center;
}

.txt8 {
  z-index: 83;
  width: 40px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 10px;
  line-height: 14px;
  text-align: center;
  align-self: center;
  margin-top: 13px;
}

.txt9 {
  z-index: 89;
  width: 31px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 16px;
  font-family: DINAlternate-Bold;
  line-height: 19px;
  text-align: center;
  align-self: center;
  margin-top: 5px;
}

.group8 {
  z-index: 95;
  width: 1px;
  height: 85px;
/*  background: url(https://lanhu.oss-cn-beijing.aliyuncs.com/SketchPng36641d03fb8bdf43a37b773993ef070e8e934c6e82a7716dd2bcc5eef400a4ca)
    100% no-repeat;*/
  margin-left: 70px;
}

.group9 {
  z-index: auto;
  width: 50px;
  height: 83px;
  margin: 1px 0 0 63px;
}

.icon6 {
  z-index: 98;
  width: 28px;
  height: 32px;
  align-self: center;
}

.word17 {
  z-index: 86;
  width: 50px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 10px;
  line-height: 14px;
  text-align: center;
  align-self: center;
  margin-top: 13px;
}

.word18 {
  z-index: 92;
  width: 24px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 16px;
  font-family: DINAlternate-Bold;
  line-height: 19px;
  text-align: center;
  align-self: center;
  margin-top: 5px;
}

.mod5 {
  z-index: 74;
  height: 121px;
  background-color: rgba(255, 255, 255, 1);
  width: 363px;
  justify-content: center;
  align-items: flex-end;
  padding-right: 63px;
}

.wrap1 {
  z-index: auto;
  width: 234px;
  height: 85px;
}

.layer14 {
  z-index: auto;
  width: 50px;
  height: 83px;
  margin-top: 1px;
}

.label5 {
  z-index: 104;
  width: 33px;
  height: 32px;
  align-self: center;
}

.word19 {
  z-index: 84;
  width: 50px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 10px;
  line-height: 14px;
  text-align: center;
  align-self: center;
  margin-top: 13px;
}

.info8 {
  z-index: 90;
  width: 31px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 16px;
  font-family: DINAlternate-Bold;
  line-height: 19px;
  text-align: center;
  align-self: center;
  margin-top: 5px;
}

.layer15 {
  z-index: 96;
  width: 1px;
  height: 85px;
 /* background: url(https://lanhu.oss-cn-beijing.aliyuncs.com/SketchPng36641d03fb8bdf43a37b773993ef070e8e934c6e82a7716dd2bcc5eef400a4ca)
    100% no-repeat;*/
  margin-left: 65px;
}

.layer16 {
  z-index: auto;
  width: 60px;
  height: 83px;
  margin: 1px 0 0 58px;
}

.icon7 {
  z-index: 108;
  width: 31px;
  height: 32px;
  align-self: center;
}

.word20 {
  z-index: 87;
  width: 60px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 10px;
  line-height: 14px;
  text-align: center;
  align-self: center;
  margin-top: 13px;
}

.word21 {
  z-index: 93;
  width: 24px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 16px;
  font-family: DINAlternate-Bold;
  line-height: 19px;
  text-align: center;
  align-self: center;
  margin-top: 5px;
}

.mod6 {
  z-index: 75;
  height: 121px;
  background-color: rgba(255, 255, 255, 1);
  width: 363px;
  justify-content: center;
  align-items: flex-end;
  padding-right: 63px;
}

.outer2 {
  z-index: auto;
  width: 234px;
  height: 85px;
}

.layer17 {
  z-index: auto;
  width: 50px;
  height: 83px;
  margin-top: 1px;
}

.icon8 {
  z-index: 113;
  width: 34px;
  height: 32px;
  align-self: center;
}

.word22 {
  z-index: 85;
  width: 50px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 10px;
  line-height: 14px;
  text-align: center;
  align-self: center;
  margin-top: 13px;
}

.word23 {
  z-index: 91;
  width: 31px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 16px;
  font-family: DINAlternate-Bold;
  line-height: 19px;
  text-align: center;
  align-self: center;
  margin-top: 5px;
}

.layer18 {
  z-index: 97;
  width: 1px;
  height: 85px;
 /* background: url(https://lanhu.oss-cn-beijing.aliyuncs.com/SketchPng36641d03fb8bdf43a37b773993ef070e8e934c6e82a7716dd2bcc5eef400a4ca)
    100% no-repeat;*/
  margin-left: 65px;
}

.layer19 {
  z-index: auto;
  width: 60px;
  height: 84px;
  margin-left: 58px;
}

.label6 {
  z-index: 118;
  width: 31px;
  height: 33px;
  align-self: center;
}

.info9 {
  z-index: 88;
  width: 60px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 10px;
  line-height: 14px;
  text-align: center;
  align-self: center;
  margin-top: 13px;
}

.word24 {
  z-index: 94;
  width: 24px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 16px;
  font-family: DINAlternate-Bold;
  line-height: 19px;
  text-align: center;
  align-self: center;
  margin-top: 5px;
}

.layer20 {
  z-index: 124;
  height: 405px;
  background-color: rgba(255, 255, 255, 1);
  align-self: center;
  margin-top: 22px;
  width: 1116px;
  justify-content: flex-end;
  padding-bottom: 14px;
  align-items: center;
}

.main6 {
  z-index: auto;
  width: 1053px;
  height: 374px;
}

.section7 {
  z-index: auto;
  width: 1052px;
  height: 30px;
  margin-left: 1px;
}

.word25 {
  z-index: 192;
  width: 72px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 18px;
  font-family: PingFang-SC-Bold;
  line-height: 25px;
  text-align: left;
  margin-top: 3px;
}

.word26 {
  z-index: 195;
  width: 72px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 18px;
  line-height: 25px;
  text-align: left;
  margin: 3px 0 0 42px;
}

.info10 {
  z-index: 197;
  width: 28px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 14px;
  line-height: 20px;
  text-align: left;
  margin: 5px 0 0 484px;
}

.info11 {
  z-index: 198;
  width: 28px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 14px;
  line-height: 20px;
  text-align: left;
  margin: 5px 0 0 29px;
}

.word27 {
  z-index: 199;
  width: 28px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 14px;
  line-height: 20px;
  text-align: left;
  margin: 5px 0 0 29px;
}

.box8 {
  z-index: 200;
  height: 30px;
  border: 0.5px solid rgba(199, 199, 199, 1);
  background-color: rgba(255, 255, 255, 1);
  margin-left: 29px;
  width: 211px;
  justify-content: center;
  align-items: flex-end;
  padding-right: 7px;
}

.outer3 {
  z-index: auto;
  width: 194px;
  height: 20px;
  justify-content: space-between;
}

.word28 {
  z-index: 201;
  width: 167px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 14px;
  line-height: 20px;
  text-align: left;
}

.icon9 {
  z-index: 202;
  width: 16px;
  height: 16px;
  margin-top: 2px;
}

.section8 {
  z-index: 323;
  width: 38px;
  height: 4px;
  border-radius: 2px;
  background-color: rgba(58, 133, 255, 1);
  align-self: flex-start;
  margin: 5px 0 0 18px;
}

.section9 {
  z-index: 324;
  height: 313px;
 /* background: url(https://lanhu.oss-cn-beijing.aliyuncs.com/SketchPng95b28cdf82d1c1561e78b0f1afb0332dcd3acbaa90f31f32ec20b5432b592e23)
    100% no-repeat;*/
  align-self: center;
  margin-top: 22px;
  width: 1052px;
  justify-content: flex-end;
  align-items: flex-start;
  position: relative;
  padding: 0 0 63px 500px;
}

.bd12 {
  z-index: 325;
  width: 1px;
  height: 161px;
/*  background: url(https://lanhu.oss-cn-beijing.aliyuncs.com/SketchPng80a8efed3ddb6c2215cba1fd9de5bfbb82b3123789fb2a3a4ad5b3039b8eb281)
    100% no-repeat;*/
}

.bd13 {
  z-index: 330;
  position: absolute;
  left: 199px;
  top: 89px;
  width: 844px;
  height: 1px;
 /* background: url(https://lanhu.oss-cn-beijing.aliyuncs.com/SketchPng57d566b40377a712f7935d911f4c351a8700b14f27161ff4b468c50d2fea7666)
    100% no-repeat;*/
}

.bd14 {
  z-index: 340;
  height: 51px;
  border-radius: 3px;
  background-color: rgba(0, 0, 0, 0.8);
  width: 72px;
  justify-content: flex-end;
  align-items: flex-start;
  position: absolute;
  left: 523px;
  top: 116px;
  padding: 0 0 10px 13px;
}

.outer4 {
  z-index: 341;
  width: 8px;
  height: 8px;
  background-color: rgba(80, 123, 253, 1);
  border-radius: 50%;
}

.infoBox1 {
  z-index: 342;
  position: absolute;
  left: 13px;
  top: 6px;
  width: 42px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(255, 255, 255, 1);
  font-size: 14px;
  line-height: 20px;
  text-align: left;
}

.bd15 {
  z-index: 334;
  position: absolute;
  left: 288px;
  top: 122px;
  width: 5px;
  height: 5px;
  background-color: rgba(80, 123, 253, 1);
  border-radius: 50%;
}


.main7 {
  z-index: auto;
  width: 5px;
  height: 5px;
  margin: 59px 0 0 157px;
}

.section10 {
  z-index: 335;
  width: 5px;
  height: 5px;
  background-color: rgba(80, 123, 253, 1);
  border-radius: 50%;
}

.main8 {
  z-index: auto;
  width: 261px;
  height: 8px;
  justify-content: space-between;
  margin: -54px 0 0 297px;
}

.group10 {
  z-index: 332;
  width: 8px;
  height: 8px;
  background-color: rgba(80, 123, 253, 1);
  border-radius: 50%;
}

.group11 {
  z-index: 337;
  width: 5px;
  height: 5px;
  background-color: rgba(80, 123, 253, 1);
  border-radius: 50%;
  margin-top: 2px;
}

.main9 {
  z-index: auto;
  width: 5px;
  height: 5px;
  margin: -16px 0 0 791px;
}

.bd20 {
  z-index: 338;
  position: absolute;
  left: 877px;
  top: 197px;
  width: 5px;
  height: 5px;
  background-color: rgba(80, 123, 253, 1);
  border-radius: 50%;
}

.bd21 {
  z-index: 336;
  position: absolute;
  left: 605px;
  top: 197px;
  width: 5px;
  height: 5px;
  background-color: rgba(80, 123, 253, 1);
  border-radius: 50%;
}

.layer22 {
  z-index: 125;
  height: 380px;
  background-color: rgba(255, 255, 255, 1);
  align-self: center;
  margin-top: 22px;
  width: 1116px;
}

.main10 {
  z-index: auto;
  width: 1048px;
  height: 30px;
  margin: 25px 0 0 32px;
}

.txt10 {
  z-index: 193;
  width: 72px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 18px;
  font-family: PingFang-SC-Bold;
  line-height: 25px;
  text-align: left;
  margin-top: 2px;
}

.word29 {
  z-index: 214;
  width: 28px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 14px;
  line-height: 20px;
  text-align: left;
  margin: 5px 0 0 46px;
}

.word30 {
  z-index: 215;
  width: 28px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 14px;
  line-height: 20px;
  text-align: left;
  margin: 5px 0 0 29px;
}

.info12 {
  z-index: 216;
  width: 28px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 14px;
  line-height: 20px;
  text-align: left;
  margin: 5px 0 0 29px;
}

.mod7 {
  z-index: 217;
  height: 30px;
  border: 0.5px solid rgba(199, 199, 199, 1);
  background-color: rgba(255, 255, 255, 1);
  margin-left: 29px;
  width: 211px;
  justify-content: center;
  align-items: flex-end;
  padding-right: 7px;
}

.bd24 {
  z-index: auto;
  width: 194px;
  height: 20px;
  justify-content: space-between;
}

.txt11 {
  z-index: 218;
  width: 167px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 14px;
  line-height: 20px;
  text-align: left;
}

.icon10 {
  z-index: 219;
  width: 16px;
  height: 16px;
  margin-top: 2px;
}

.word31 {
  z-index: 194;
  width: 72px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 18px;
  font-family: PingFang-SC-Bold;
  line-height: 25px;
  text-align: left;
  margin: 2px 0 0 47px;
}

.word32 {
  z-index: 231;
  width: 28px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 14px;
  line-height: 20px;
  text-align: left;
  margin: 5px 0 0 47px;
}

.word33 {
  z-index: 232;
  width: 28px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 14px;
  line-height: 20px;
  text-align: left;
  margin: 5px 0 0 29px;
}

.word34 {
  z-index: 233;
  width: 28px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 14px;
  line-height: 20px;
  text-align: left;
  margin: 5px 0 0 29px;
}

.mod8 {
  z-index: 234;
  height: 30px;
  border: 0.5px solid rgba(199, 199, 199, 1);
  background-color: rgba(255, 255, 255, 1);
  margin-left: 29px;
  width: 211px;
  justify-content: center;
  align-items: flex-end;
  padding-right: 7px;
}

.section11 {
  z-index: auto;
  width: 194px;
  height: 20px;
  justify-content: space-between;
}

.txt12 {
  z-index: 235;
  width: 167px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 14px;
  line-height: 20px;
  text-align: left;
}

.icon11 {
  z-index: 236;
  width: 16px;
  height: 16px;
  margin-top: 2px;
}

.main11 {
  z-index: auto;
  width: 1048px;
  height: 60px;
  justify-content: space-between;
  margin: 21px 0 0 32px;
}

.section12 {
  z-index: 156;
  height: 60px;
  background-color: rgba(247, 248, 250, 1);
  width: 500px;
  justify-content: flex-start;
  align-items: flex-start;
  padding: 17px 0 0 42px;
}

.mod9 {
  z-index: auto;
  width: 370px;
  height: 20px;
}

.info13 {
  z-index: 158;
  width: 28px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 14px;
  line-height: 20px;
  text-align: left;
}

.word35 {
  z-index: 160;
  width: 28px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 14px;
  line-height: 20px;
  text-align: left;
  margin-left: 92px;
}

.word36 {
  z-index: 162;
  width: 28px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 14px;
  line-height: 20px;
  text-align: left;
  margin-left: 194px;
}

.section13 {
  z-index: 157;
  height: 60px;
  background-color: rgba(247, 248, 250, 1);
  width: 501px;
  justify-content: flex-start;
  align-items: flex-start;
  padding: 17px 0 0 41px;
}

.outer5 {
  z-index: auto;
  width: 372px;
  height: 20px;
}

.word37 {
  z-index: 159;
  width: 28px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 14px;
  line-height: 20px;
  text-align: left;
}

.word38 {
  z-index: 161;
  width: 28px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 14px;
  line-height: 20px;
  text-align: left;
  margin-left: 94px;
}

.info14 {
  z-index: 163;
  width: 28px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 14px;
  line-height: 20px;
  text-align: center;
  margin-left: 194px;
}

.main12 {
  z-index: auto;
  width: 898px;
  height: 14px;
  margin: 10px 0 0 88px;
}

.word39 {
  z-index: 164;
  width: 5px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 10px;
  line-height: 14px;
  text-align: left;
}

.info15 {
  z-index: 126;
  width: 60px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 10px;
  line-height: 14px;
  text-align: left;
  margin-left: 85px;
}

.info16 {
  z-index: 136;
  width: 17px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 10px;
  line-height: 14px;
  text-align: left;
  margin-left: 183px;
}

.word40 {
  z-index: 165;
  width: 5px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 10px;
  line-height: 14px;
  text-align: left;
  margin-left: 198px;
}

.word41 {
  z-index: 127;
  width: 60px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 10px;
  line-height: 14px;
  text-align: left;
  margin-left: 85px;
}

.txt13 {
  z-index: 137;
  width: 17px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 10px;
  line-height: 14px;
  text-align: left;
  margin-left: 183px;
}

.main13 {
  z-index: auto;
  width: 1051px;
  height: 1px;
  justify-content: space-between;
  margin: 14px 0 0 33px;
}

.outer6 {
  z-index: 146;
  width: 504px;
  height: 1px;
  background: url(https://lanhu.oss-cn-beijing.aliyuncs.com/SketchPng6a1425b29d394a9bfa36622c24af126dc4e63abce9afc0f0caf6ee2b8f63f747)
    100% no-repeat;
}

.outer7 {
  z-index: 147;
  width: 503px;
  height: 1px;
  background: url(https://lanhu.oss-cn-beijing.aliyuncs.com/SketchPng6dd4d8ec8ee12e99daf17310ad69f81b79806ed329969e91cd297038e08a4048)
    100% no-repeat;
}

.main14 {
  z-index: auto;
  width: 899px;
  height: 14px;
  margin: 12px 0 0 87px;
}

.info17 {
  z-index: 166;
  width: 6px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 10px;
  line-height: 14px;
  text-align: left;
}

.info18 {
  z-index: 128;
  width: 60px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 10px;
  line-height: 14px;
  text-align: left;
  margin-left: 85px;
}

.word42 {
  z-index: 138;
  width: 17px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 10px;
  line-height: 14px;
  text-align: left;
  margin-left: 183px;
}

.info19 {
  z-index: 167;
  width: 6px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 10px;
  line-height: 14px;
  text-align: left;
  margin-left: 196px;
}

.word43 {
  z-index: 129;
  width: 60px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 10px;
  line-height: 14px;
  text-align: left;
  margin-left: 86px;
}

.word44 {
  z-index: 139;
  width: 17px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 10px;
  line-height: 14px;
  text-align: left;
  margin-left: 183px;
}

.main15 {
  z-index: auto;
  width: 1051px;
  height: 1px;
  justify-content: space-between;
  margin: 14px 0 0 33px;
}

.bd25 {
  z-index: 148;
  width: 504px;
  height: 1px;
  background: url(https://lanhu.oss-cn-beijing.aliyuncs.com/SketchPng6a1425b29d394a9bfa36622c24af126dc4e63abce9afc0f0caf6ee2b8f63f747)
    100% no-repeat;
}

.bd26 {
  z-index: 149;
  width: 503px;
  height: 1px;
  background: url(https://lanhu.oss-cn-beijing.aliyuncs.com/SketchPng6dd4d8ec8ee12e99daf17310ad69f81b79806ed329969e91cd297038e08a4048)
    100% no-repeat;
}

.main16 {
  z-index: auto;
  width: 894px;
  height: 14px;
  margin: 12px 0 0 87px;
}

.word45 {
  z-index: 168;
  width: 6px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 10px;
  line-height: 14px;
  text-align: left;
}

.word46 {
  z-index: 130;
  width: 60px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 10px;
  line-height: 14px;
  text-align: left;
  margin-left: 85px;
}

.word47 {
  z-index: 140;
  width: 12px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 10px;
  line-height: 14px;
  text-align: left;
  margin-left: 183px;
}

.word48 {
  z-index: 169;
  width: 6px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 10px;
  line-height: 14px;
  text-align: left;
  margin-left: 201px;
}

.info20 {
  z-index: 131;
  width: 60px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 10px;
  line-height: 14px;
  text-align: left;
  margin-left: 86px;
}

.word49 {
  z-index: 141;
  width: 12px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 10px;
  line-height: 14px;
  text-align: left;
  margin-left: 183px;
}

.main17 {
  z-index: auto;
  width: 1051px;
  height: 1px;
  justify-content: space-between;
  margin: 14px 0 0 33px;
}

.main18 {
  z-index: 150;
  width: 504px;
  height: 1px;
  background: url(https://lanhu.oss-cn-beijing.aliyuncs.com/SketchPng6a1425b29d394a9bfa36622c24af126dc4e63abce9afc0f0caf6ee2b8f63f747)
    100% no-repeat;
}

.main19 {
  z-index: 151;
  width: 503px;
  height: 1px;
  background: url(https://lanhu.oss-cn-beijing.aliyuncs.com/SketchPng6dd4d8ec8ee12e99daf17310ad69f81b79806ed329969e91cd297038e08a4048)
    100% no-repeat;
}

.main20 {
  z-index: auto;
  width: 894px;
  height: 14px;
  margin: 11px 0 0 87px;
}

.info21 {
  z-index: 170;
  width: 6px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 10px;
  line-height: 14px;
  text-align: left;
}

.word50 {
  z-index: 132;
  width: 60px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 10px;
  line-height: 14px;
  text-align: left;
  margin-left: 85px;
}

.txt14 {
  z-index: 142;
  width: 12px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 10px;
  line-height: 14px;
  text-align: left;
  margin-left: 183px;
}

.txt15 {
  z-index: 171;
  width: 6px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 10px;
  line-height: 14px;
  text-align: left;
  margin-left: 201px;
}

.word51 {
  z-index: 133;
  width: 60px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 10px;
  line-height: 14px;
  text-align: left;
  margin-left: 86px;
}

.txt16 {
  z-index: 143;
  width: 12px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 10px;
  line-height: 14px;
  text-align: left;
  margin-left: 183px;
}

.main21 {
  z-index: auto;
  width: 1051px;
  height: 1px;
  justify-content: space-between;
  margin: 15px 0 0 33px;
}

.mod10 {
  z-index: 152;
  width: 504px;
  height: 1px;
  background: url(https://lanhu.oss-cn-beijing.aliyuncs.com/SketchPng6a1425b29d394a9bfa36622c24af126dc4e63abce9afc0f0caf6ee2b8f63f747)
    100% no-repeat;
}

.mod11 {
  z-index: 153;
  width: 503px;
  height: 1px;
  background: url(https://lanhu.oss-cn-beijing.aliyuncs.com/SketchPng6dd4d8ec8ee12e99daf17310ad69f81b79806ed329969e91cd297038e08a4048)
    100% no-repeat;
}

.main22 {
  z-index: auto;
  width: 894px;
  height: 14px;
  margin: 11px 0 0 87px;
}

.txt17 {
  z-index: 172;
  width: 6px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 10px;
  line-height: 14px;
  text-align: left;
}

.info22 {
  z-index: 134;
  width: 60px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 10px;
  line-height: 14px;
  text-align: left;
  margin-left: 85px;
}

.word52 {
  z-index: 144;
  width: 12px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 10px;
  line-height: 14px;
  text-align: left;
  margin-left: 183px;
}

.word53 {
  z-index: 173;
  width: 6px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 10px;
  line-height: 14px;
  text-align: left;
  margin-left: 201px;
}

.info23 {
  z-index: 135;
  width: 60px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 10px;
  line-height: 14px;
  text-align: left;
  margin-left: 86px;
}

.info24 {
  z-index: 145;
  width: 12px;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 10px;
  line-height: 14px;
  text-align: left;
  margin-left: 183px;
}

.main23 {
  z-index: auto;
  width: 1051px;
  height: 1px;
  justify-content: space-between;
  margin: 19px 0 0 33px;
}

html {
  font-size: 37.5px;
}

.page {
  z-index: 1;
  position: relative;
  width: 30.88rem;
  height: 37.414rem;
  overflow: hidden;
}

.section1 {
  z-index: 2;
  height: 37.414rem;
  background-color: rgba(247, 248, 250, 1);
  width: 30.88rem;
  justify-content: center;
  align-items: flex-end;
  padding-right: 0.48rem;
}

.mod1 {
  z-index: auto;
  width: 29.814rem;
  height: 36.027rem;
}

.layer1 {
  z-index: auto;
  width: 29.76rem;
  height: 2.4rem;
  justify-content: space-between;
}

.section2 {
  z-index: 3;
  height: 2.4rem;
  background-color: rgba(255, 255, 255, 1);
  width: 7.254rem;
  justify-content: flex-end;
}

.main1 {
  z-index: auto;
  width: 7.254rem;
  height: 1.894rem;
}

.main2 {
  z-index: auto;
  width: 2.56rem;
  height: 0.534rem;
  margin-left: 0.56rem;
  justify-content: space-between;
}

.mod2 {
  z-index: 260;
  width: 0.267rem;
  height: 0.267rem;
  border-radius: 50%;
  background: url(https://lanhu.oss-cn-beijing.aliyuncs.com/SketchPngc3ded468654290144abc293565957bd3e11ad3da7f6f3cc176aa4530f63fa506) -0.054rem -0.054rem
    no-repeat;
  background-size: 0.374rem 0.374rem;
  margin-top: 0.134rem;
}

.info1 {
  z-index: 183;
  width: 1.867rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 0.373rem;
  line-height: 0.534rem;
  text-align: center;
}

.main3 {
  z-index: auto;
  width: 5.627rem;
  height: 0.667rem;
  margin: 0.187rem 0 0 1.254rem;
}

.word1 {
  z-index: 190;
  width: 1.174rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.48rem;
  font-family: PingFang-SC-Bold;
  line-height: 0.667rem;
  text-align: left;
}

.word2 {
  z-index: 253;
  width: 0.8rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 0.266rem;
  line-height: 0.374rem;
  text-align: left;
  margin: 0.134rem 0 0 1.894rem;
}

.icon1 {
  z-index: 264;
  width: 0.294rem;
  height: 0.187rem;
  margin: 0.24rem 0 0 0.267rem;
}

.info2 {
  z-index: 252;
  width: 0.934rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 0.373rem;
  line-height: 0.534rem;
  text-align: left;
  margin: 0.054rem 0 0 0.267rem;
}

.main4 {
  z-index: 179;
  width: 7.254rem;
  height: 0.107rem;
  background-color: rgba(58, 133, 255, 1);
  align-self: center;
  margin-top: 0.4rem;
}

.section3 {
  z-index: 176;
  height: 2.4rem;
  background-color: rgba(255, 255, 255, 1);
  width: 7.254rem;
  justify-content: flex-end;
}

.layer2 {
  z-index: auto;
  width: 7.254rem;
  height: 1.894rem;
}

.bd1 {
  z-index: auto;
  width: 3.574rem;
  height: 0.534rem;
  margin-left: 0.56rem;
  justify-content: space-between;
}

.section4 {
  z-index: 261;
  width: 0.267rem;
  height: 0.267rem;
  border-radius: 50%;
  background: url(https://lanhu.oss-cn-beijing.aliyuncs.com/SketchPng9240b430dce1915d949da3374c547e66fdc6f07f5e4d5d3a8c6949218db3f189) -0.054rem -0.054rem
    no-repeat;
  background-size: 0.374rem 0.374rem;
  margin-top: 0.134rem;
}

.word3 {
  z-index: 187;
  width: 2.88rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 0.373rem;
  line-height: 0.534rem;
  text-align: left;
}

.bd2 {
  z-index: auto;
  width: 5.627rem;
  height: 0.667rem;
  margin: 0.187rem 0 0 1.254rem;
}

.word4 {
  z-index: 249;
  width: 1.867rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.48rem;
  font-family: PingFang-SC-Bold;
  line-height: 0.667rem;
  text-align: left;
}

.info3 {
  z-index: 254;
  width: 0.8rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 0.266rem;
  line-height: 0.374rem;
  text-align: left;
  margin: 0.134rem 0 0 1.2rem;
}

.icon2 {
  z-index: 265;
  width: 0.294rem;
  height: 0.187rem;
  margin: 0.24rem 0 0 0.267rem;
}

.txt1 {
  z-index: 257;
  width: 0.934rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 0.373rem;
  line-height: 0.534rem;
  text-align: left;
  margin: 0.054rem 0 0 0.267rem;
}

.bd3 {
  z-index: 180;
  width: 7.254rem;
  height: 0.107rem;
  background-color: rgba(109, 116, 255, 1);
  align-self: center;
  margin-top: 0.4rem;
}

.section5 {
  z-index: 177;
  height: 2.4rem;
  background-color: rgba(255, 255, 255, 1);
  width: 7.254rem;
  justify-content: flex-end;
}

.bd4 {
  z-index: auto;
  width: 7.254rem;
  height: 1.894rem;
}

.box1 {
  z-index: auto;
  width: 2.934rem;
  height: 0.534rem;
  margin-left: 0.56rem;
  justify-content: space-between;
}

.mod3 {
  z-index: 262;
  width: 0.267rem;
  height: 0.267rem;
  border-radius: 50%;
  background: url(https://lanhu.oss-cn-beijing.aliyuncs.com/SketchPngaa2498c6b2a9f641a8b1603460ca2fc89fae741316b609831ff75619669d342d) -0.054rem -0.054rem
    no-repeat;
  background-size: 0.374rem 0.374rem;
  margin-top: 0.134rem;
}

.txt2 {
  z-index: 188;
  width: 2.24rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 0.373rem;
  line-height: 0.534rem;
  text-align: left;
}

.box2 {
  z-index: auto;
  width: 5.6rem;
  height: 0.667rem;
  margin: 0.187rem 0 0 1.254rem;
}

.info4 {
  z-index: 250;
  width: 0.587rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.48rem;
  font-family: PingFang-SC-Bold;
  line-height: 0.667rem;
  text-align: left;
}

.word5 {
  z-index: 255;
  width: 0.8rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 0.266rem;
  line-height: 0.374rem;
  text-align: left;
  margin: 0.134rem 0 0 2.454rem;
}

.icon3 {
  z-index: 266;
  width: 0.294rem;
  height: 0.187rem;
  margin: 0.24rem 0 0 0.267rem;
}

.word6 {
  z-index: 258;
  width: 0.934rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 0.373rem;
  line-height: 0.534rem;
  text-align: left;
  margin: 0.054rem 0 0 0.267rem;
}

.box3 {
  z-index: 181;
  width: 7.254rem;
  height: 0.107rem;
  background-color: rgba(71, 215, 223, 1);
  align-self: center;
  margin-top: 0.4rem;
}

.section6 {
  z-index: 178;
  height: 2.4rem;
  background-color: rgba(255, 255, 255, 1);
  width: 7.254rem;
  justify-content: flex-end;
}

.layer3 {
  z-index: auto;
  width: 7.254rem;
  height: 1.894rem;
}

.bd5 {
  z-index: auto;
  width: 4.32rem;
  height: 0.534rem;
  margin-left: 0.56rem;
  justify-content: space-between;
}

.bd6 {
  z-index: 263;
  width: 0.267rem;
  height: 0.267rem;
  border-radius: 50%;
  background: url(https://lanhu.oss-cn-beijing.aliyuncs.com/SketchPng95ba6b75dfecf2563cb774f721f652fc099ef2e0f4cff514d561b5a10f746b29) -0.054rem -0.054rem
    no-repeat;
  background-size: 0.374rem 0.374rem;
  margin-top: 0.134rem;
}

.info5 {
  z-index: 189;
  width: 3.627rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 0.373rem;
  line-height: 0.534rem;
  text-align: left;
}

.bd7 {
  z-index: auto;
  width: 5.6rem;
  height: 0.667rem;
  margin: 0.187rem 0 0 1.254rem;
}

.word7 {
  z-index: 251;
  width: 1.574rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.48rem;
  font-family: PingFang-SC-Bold;
  line-height: 0.667rem;
  text-align: left;
}

.word8 {
  z-index: 256;
  width: 0.8rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 0.266rem;
  line-height: 0.374rem;
  text-align: left;
  margin: 0.134rem 0 0 1.467rem;
}

.icon4 {
  z-index: 267;
  width: 0.294rem;
  height: 0.187rem;
  margin: 0.24rem 0 0 0.267rem;
}

.txt3 {
  z-index: 259;
  width: 0.934rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 0.373rem;
  line-height: 0.534rem;
  text-align: left;
  margin: 0.054rem 0 0 0.267rem;
}

.bd8 {
  z-index: 182;
  width: 7.254rem;
  height: 0.107rem;
  background-color: rgba(255, 173, 96, 1);
  align-self: center;
  margin-top: 0.4rem;
}

.layer4 {
  z-index: auto;
  width: 29.76rem;
  height: 3.227rem;
  margin-top: 0.64rem;
  justify-content: space-between;
}

.box4 {
  z-index: 4;
  height: 3.227rem;
  background-color: rgba(255, 255, 255, 1);
  width: 9.68rem;
  justify-content: center;
  align-items: flex-start;
  padding-left: 1.067rem;
}

.layer5 {
  z-index: auto;
  width: 5.014rem;
  height: 1.6rem;
  justify-content: space-between;
}

.img1 {
  z-index: 268;
  width: 1.547rem;
  height: 1.547rem;
  margin-top: 0.054rem;
}

.outer1 {
  z-index: auto;
  width: 2.454rem;
  height: 1.6rem;
}

.word9 {
  z-index: 184;
  width: 2.134rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 0.373rem;
  line-height: 0.534rem;
  text-align: left;
  align-self: flex-start;
}

.word10 {
  z-index: 191;
  width: 2.454rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.48rem;
  font-family: PingFang-SC-Bold;
  line-height: 0.667rem;
  text-align: left;
  align-self: center;
  margin-top: 0.4rem;
}

.box5 {
  z-index: 174;
  height: 3.227rem;
  background-color: rgba(255, 255, 255, 1);
  width: 9.707rem;
  justify-content: center;
  align-items: flex-start;
  padding-left: 1.28rem;
}

.bd9 {
  z-index: auto;
  width: 4.694rem;
  height: 1.6rem;
  justify-content: space-between;
}

.img2 {
  z-index: 296;
  width: 1.547rem;
  height: 1.547rem;
  margin-top: 0.054rem;
}

.layer6 {
  z-index: auto;
  width: 2.134rem;
  height: 1.6rem;
}

.info6 {
  z-index: 185;
  width: 2.134rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 0.373rem;
  line-height: 0.534rem;
  text-align: left;
  align-self: center;
}

.word11 {
  z-index: 247;
  width: 1.44rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.48rem;
  font-family: PingFang-SC-Bold;
  line-height: 0.667rem;
  text-align: left;
  align-self: flex-start;
  margin-top: 0.4rem;
}

.box6 {
  z-index: 175;
  height: 3.227rem;
  background-color: rgba(255, 255, 255, 1);
  width: 9.68rem;
  justify-content: center;
  align-items: flex-start;
  padding-left: 1.227rem;
}

.main5 {
  z-index: auto;
  width: 4.694rem;
  height: 1.6rem;
  justify-content: space-between;
}

.img3 {
  z-index: 312;
  width: 1.547rem;
  height: 1.547rem;
  margin-top: 0.054rem;
}

.layer7 {
  z-index: auto;
  width: 2.134rem;
  height: 1.6rem;
}

.txt4 {
  z-index: 186;
  width: 2.134rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 0.373rem;
  line-height: 0.534rem;
  text-align: left;
  align-self: center;
}

.word12 {
  z-index: 248;
  width: 1.734rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.48rem;
  font-family: PingFang-SC-Bold;
  line-height: 0.667rem;
  text-align: left;
  align-self: flex-start;
  margin-top: 0.4rem;
}

.layer8 {
  z-index: auto;
  width: 100%;
  height: 3.227rem;
  margin-top: 0.614rem;
  justify-content: space-between;
}
.bd10 {
  z-index: auto;
  width: 2.32rem;
  height: 0.534rem;
  justify-content: space-between;
  margin: 0.774rem 0 0 0.987rem;
}

.word13 {
  z-index: 64;
  width: 1.867rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(255, 255, 255, 1);
  font-size: 0.373rem;
  line-height: 0.534rem;
  text-align: left;
}

.icon5 {
  z-index: 68;
  width: 0.134rem;
  height: 0.24rem;
  margin-top: 0.134rem;
}

.bd11 {
  z-index: auto;
  width: 0.747rem;
  height: 0.854rem;
  margin: 0.294rem 0 0 0.987rem;
}

.word14 {
  z-index: 60;
  width: 0.747rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(255, 255, 255, 1);
  font-size: 0.613rem;
  font-family: PingFang-SC-Bold;
  line-height: 0.854rem;
  text-align: left;
}

.layer9 {
  z-index: auto;
  width: 2.694rem;
  height: 0.534rem;
  justify-content: space-between;
  margin: 0.774rem 0 0 0.987rem;
}

.txt5 {
  z-index: 66;
  width: 2.24rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(255, 255, 255, 1);
  font-size: 0.373rem;
  line-height: 0.534rem;
  text-align: left;
}

.label1 {
  z-index: 69;
  width: 0.134rem;
  height: 0.24rem;
  margin-top: 0.134rem;
}

.layer10 {
  z-index: auto;
  width: 0.374rem;
  height: 0.854rem;
  margin: 0.294rem 0 0 0.987rem;
}

.info7 {
  z-index: 62;
  width: 0.374rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(255, 255, 255, 1);
  font-size: 0.613rem;
  font-family: PingFang-SC-Bold;
  line-height: 0.854rem;
  text-align: left;
}

.group4 {
  z-index: auto;
  width: 1.574rem;
  height: 0.534rem;
  justify-content: space-between;
  margin: 0.774rem 0 0 0.987rem;
}

.word15 {
  z-index: 65;
  width: 1.12rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(255, 255, 255, 1);
  font-size: 0.373rem;
  line-height: 0.534rem;
  text-align: left;
}

.label2 {
  z-index: 70;
  width: 0.134rem;
  height: 0.24rem;
  margin-top: 0.134rem;
}

.group5 {
  z-index: auto;
  width: 0.747rem;
  height: 0.854rem;
  margin: 0.294rem 0 0 1.014rem;
}

.txt6 {
  z-index: 61;
  width: 0.747rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(255, 255, 255, 1);
  font-size: 0.613rem;
  font-family: PingFang-SC-Bold;
  line-height: 0.854rem;
  text-align: left;
}

.layer11 {
  z-index: auto;
  width: 2.32rem;
  height: 0.534rem;
  justify-content: space-between;
  margin: 0.774rem 0 0 0.987rem;
}

.word16 {
  z-index: 67;
  width: 1.867rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(255, 255, 255, 1);
  font-size: 0.373rem;
  line-height: 0.534rem;
  text-align: left;
}

.label3 {
  z-index: 71;
  width: 0.134rem;
  height: 0.24rem;
  margin-top: 0.134rem;
}

.layer12 {
  z-index: auto;
  width: 0.374rem;
  height: 0.854rem;
  margin: 0.294rem 0 0 0.987rem;
}

.txt7 {
  z-index: 63;
  width: 0.374rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(255, 255, 255, 1);
  font-size: 0.613rem;
  font-family: PingFang-SC-Bold;
  line-height: 0.854rem;
  text-align: left;
}

.layer13 {
  z-index: auto;
  width: 29.76rem;
  height: 3.227rem;
  margin-top: 0.587rem;
  justify-content: space-between;
}

.mod4 {
  z-index: 73;
  height: 3.227rem;
  background-color: rgba(255, 255, 255, 1);
  width: 9.68rem;
  justify-content: center;
  align-items: flex-end;
  padding-right: 1.814rem;
}

.box7 {
  z-index: auto;
  width: 5.974rem;
  height: 2.267rem;
}

.group7 {
  z-index: auto;
  width: 1.067rem;
  height: 2.24rem;
}

.label4 {
  z-index: 76;
  width: 0.694rem;
  height: 0.88rem;
  align-self: center;
}

.txt8 {
  z-index: 83;
  width: 1.067rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 0.266rem;
  line-height: 0.374rem;
  text-align: center;
  align-self: center;
  margin-top: 0.347rem;
}

.txt9 {
  z-index: 89;
  width: 0.827rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.426rem;
  font-family: DINAlternate-Bold;
  line-height: 0.507rem;
  text-align: center;
  align-self: center;
  margin-top: 0.134rem;
}

.group8 {
  z-index: 95;
  width: 0.027rem;
  height: 2.267rem;
  background: url(https://lanhu.oss-cn-beijing.aliyuncs.com/SketchPng36641d03fb8bdf43a37b773993ef070e8e934c6e82a7716dd2bcc5eef400a4ca)
    100% no-repeat;
  margin-left: 1.867rem;
}

.group9 {
  z-index: auto;
  width: 1.334rem;
  height: 2.214rem;
  margin: 0.027rem 0 0 1.68rem;
}

.icon6 {
  z-index: 98;
  width: 0.747rem;
  height: 0.854rem;
  align-self: center;
}

.word17 {
  z-index: 86;
  width: 1.334rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 0.266rem;
  line-height: 0.374rem;
  text-align: center;
  align-self: center;
  margin-top: 0.347rem;
}

.word18 {
  z-index: 92;
  width: 0.64rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.426rem;
  font-family: DINAlternate-Bold;
  line-height: 0.507rem;
  text-align: center;
  align-self: center;
  margin-top: 0.134rem;
}

.mod5 {
  z-index: 74;
  height: 3.227rem;
  background-color: rgba(255, 255, 255, 1);
  width: 9.68rem;
  justify-content: center;
  align-items: flex-end;
  padding-right: 1.68rem;
}

.wrap1 {
  z-index: auto;
  width: 6.24rem;
  height: 2.267rem;
}

.layer14 {
  z-index: auto;
  width: 1.334rem;
  height: 2.214rem;
  margin-top: 0.027rem;
}

.label5 {
  z-index: 104;
  width: 0.88rem;
  height: 0.854rem;
  align-self: center;
}

.word19 {
  z-index: 84;
  width: 1.334rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 0.266rem;
  line-height: 0.374rem;
  text-align: center;
  align-self: center;
  margin-top: 0.347rem;
}

.info8 {
  z-index: 90;
  width: 0.827rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.426rem;
  font-family: DINAlternate-Bold;
  line-height: 0.507rem;
  text-align: center;
  align-self: center;
  margin-top: 0.134rem;
}

.layer15 {
  z-index: 96;
  width: 0.027rem;
  height: 2.267rem;
  background: url(https://lanhu.oss-cn-beijing.aliyuncs.com/SketchPng36641d03fb8bdf43a37b773993ef070e8e934c6e82a7716dd2bcc5eef400a4ca)
    100% no-repeat;
  margin-left: 1.734rem;
}

.layer16 {
  z-index: auto;
  width: 1.6rem;
  height: 2.214rem;
  margin: 0.027rem 0 0 1.547rem;
}

.icon7 {
  z-index: 108;
  width: 0.827rem;
  height: 0.854rem;
  align-self: center;
}

.word20 {
  z-index: 87;
  width: 1.6rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 0.266rem;
  line-height: 0.374rem;
  text-align: center;
  align-self: center;
  margin-top: 0.347rem;
}

.word21 {
  z-index: 93;
  width: 0.64rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.426rem;
  font-family: DINAlternate-Bold;
  line-height: 0.507rem;
  text-align: center;
  align-self: center;
  margin-top: 0.134rem;
}

.mod6 {
  z-index: 75;
  height: 3.227rem;
  background-color: rgba(255, 255, 255, 1);
  width: 9.68rem;
  justify-content: center;
  align-items: flex-end;
  padding-right: 1.68rem;
}

.outer2 {
  z-index: auto;
  width: 6.24rem;
  height: 2.267rem;
}

.layer17 {
  z-index: auto;
  width: 1.334rem;
  height: 2.214rem;
  margin-top: 0.027rem;
}

.icon8 {
  z-index: 113;
  width: 0.907rem;
  height: 0.854rem;
  align-self: center;
}

.word22 {
  z-index: 85;
  width: 1.334rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 0.266rem;
  line-height: 0.374rem;
  text-align: center;
  align-self: center;
  margin-top: 0.347rem;
}

.word23 {
  z-index: 91;
  width: 0.827rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.426rem;
  font-family: DINAlternate-Bold;
  line-height: 0.507rem;
  text-align: center;
  align-self: center;
  margin-top: 0.134rem;
}

.layer18 {
  z-index: 97;
  width: 0.027rem;
  height: 2.267rem;
  background: url(https://lanhu.oss-cn-beijing.aliyuncs.com/SketchPng36641d03fb8bdf43a37b773993ef070e8e934c6e82a7716dd2bcc5eef400a4ca)
    100% no-repeat;
  margin-left: 1.734rem;
}

.layer19 {
  z-index: auto;
  width: 1.6rem;
  height: 2.24rem;
  margin-left: 1.547rem;
}

.label6 {
  z-index: 118;
  width: 0.827rem;
  height: 0.88rem;
  align-self: center;
}

.info9 {
  z-index: 88;
  width: 1.6rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 0.266rem;
  line-height: 0.374rem;
  text-align: center;
  align-self: center;
  margin-top: 0.347rem;
}

.word24 {
  z-index: 94;
  width: 0.64rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.426rem;
  font-family: DINAlternate-Bold;
  line-height: 0.507rem;
  text-align: center;
  align-self: center;
  margin-top: 0.134rem;
}

.layer20 {
  z-index: 124;
  height: 10.8rem;
  background-color: rgba(255, 255, 255, 1);
  align-self: center;
  margin-top: 0.587rem;
  width: 29.76rem;
  justify-content: flex-end;
  padding-bottom: 0.374rem;
  align-items: center;
}

.main6 {
  z-index: auto;
  width: 28.08rem;
  height: 9.974rem;
}

.section7 {
  z-index: auto;
  width: 28.054rem;
  height: 0.8rem;
  margin-left: 0.027rem;
}

.word25 {
  z-index: 192;
  width: 1.92rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.48rem;
  font-family: PingFang-SC-Bold;
  line-height: 0.667rem;
  text-align: left;
  margin-top: 0.08rem;
}

.word26 {
  z-index: 195;
  width: 1.92rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.48rem;
  line-height: 0.667rem;
  text-align: left;
  margin: 0.08rem 0 0 1.12rem;
}

.info10 {
  z-index: 197;
  width: 0.747rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 0.373rem;
  line-height: 0.534rem;
  text-align: left;
  margin: 0.134rem 0 0 12.907rem;
}

.info11 {
  z-index: 198;
  width: 0.747rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.373rem;
  line-height: 0.534rem;
  text-align: left;
  margin: 0.134rem 0 0 0.774rem;
}

.word27 {
  z-index: 199;
  width: 0.747rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 0.373rem;
  line-height: 0.534rem;
  text-align: left;
  margin: 0.134rem 0 0 0.774rem;
}

.box8 {
  z-index: 200;
  height: 0.8rem;
  border: 0.5px solid rgba(199, 199, 199, 1);
  background-color: rgba(255, 255, 255, 1);
  margin-left: 0.774rem;
  width: 5.627rem;
  justify-content: center;
  align-items: flex-end;
  padding-right: 0.187rem;
}

.outer3 {
  z-index: auto;
  width: 5.174rem;
  height: 0.534rem;
  justify-content: space-between;
}

.word28 {
  z-index: 201;
  width: 4.454rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 0.373rem;
  line-height: 0.534rem;
  text-align: left;
}

.icon9 {
  z-index: 202;
  width: 0.427rem;
  height: 0.427rem;
  margin-top: 0.054rem;
}

.section8 {
  z-index: 323;
  width: 1.014rem;
  height: 0.107rem;
  border-radius: 2px;
  background-color: rgba(58, 133, 255, 1);
  align-self: flex-start;
  margin: 0.134rem 0 0 0.48rem;
}

.section9 {
  z-index: 324;
  height: 8.347rem;
  background: url(https://lanhu.oss-cn-beijing.aliyuncs.com/SketchPng95b28cdf82d1c1561e78b0f1afb0332dcd3acbaa90f31f32ec20b5432b592e23)
    100% no-repeat;
  align-self: center;
  margin-top: 0.587rem;
  width: 28.054rem;
  justify-content: flex-end;
  align-items: flex-start;
  position: relative;
  padding: 0 0 1.68rem 13.334rem;
}

.bd12 {
  z-index: 325;
  width: 0.027rem;
  height: 4.294rem;
  background: url(https://lanhu.oss-cn-beijing.aliyuncs.com/SketchPng80a8efed3ddb6c2215cba1fd9de5bfbb82b3123789fb2a3a4ad5b3039b8eb281)
    100% no-repeat;
}

.bd13 {
  z-index: 330;
  position: absolute;
  left: 5.307rem;
  top: 2.374rem;
  width: 22.507rem;
  height: 0.027rem;
  background: url(https://lanhu.oss-cn-beijing.aliyuncs.com/SketchPng57d566b40377a712f7935d911f4c351a8700b14f27161ff4b468c50d2fea7666)
    100% no-repeat;
}

.bd14 {
  z-index: 340;
  height: 1.36rem;
  border-radius: 3px;
  background-color: rgba(0, 0, 0, 0.8);
  width: 1.92rem;
  justify-content: flex-end;
  align-items: flex-start;
  position: absolute;
  left: 13.947rem;
  top: 3.094rem;
  padding: 0 0 0.267rem 0.347rem;
}

.outer4 {
  z-index: 341;
  width: 0.214rem;
  height: 0.214rem;
  background-color: rgba(80, 123, 253, 1);
  border-radius: 50%;
}

.infoBox1 {
  z-index: 342;
  position: absolute;
  left: 0.347rem;
  top: 0.16rem;
  width: 1.12rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(255, 255, 255, 1);
  font-size: 0.373rem;
  line-height: 0.534rem;
  text-align: left;
}

.bd15 {
  z-index: 334;
  position: absolute;
  left: 7.68rem;
  top: 3.254rem;
  width: 0.134rem;
  height: 0.134rem;
  background-color: rgba(80, 123, 253, 1);
  border-radius: 50%;
}


.main7 {
  z-index: auto;
  width: 0.134rem;
  height: 0.134rem;
  margin: 1.574rem 0 0 4.187rem;
}

.section10 {
  z-index: 335;
  width: 0.134rem;
  height: 0.134rem;
  background-color: rgba(80, 123, 253, 1);
  border-radius: 50%;
}

.main8 {
  z-index: auto;
  width: 6.96rem;
  height: 0.214rem;
  justify-content: space-between;
  margin: -1.44rem 0 0 7.92rem;
}

.group10 {
  z-index: 332;
  width: 0.214rem;
  height: 0.214rem;
  background-color: rgba(80, 123, 253, 1);
  border-radius: 50%;
}

.group11 {
  z-index: 337;
  width: 0.134rem;
  height: 0.134rem;
  background-color: rgba(80, 123, 253, 1);
  border-radius: 50%;
  margin-top: 0.054rem;
}

.main9 {
  z-index: auto;
  width: 0.134rem;
  height: 0.134rem;
  margin: -0.427rem 0 0 21.094rem;
}

.layer21 {
  z-index: 339;
  width: 0.134rem;
  height: 0.134rem;
  background-color: rgba(80, 123, 253, 1);
  border-radius: 50%;
}


.bd18 {
  z-index: 333;
  position: absolute;
  left: 5.227rem;
  top: 4.454rem;
  width: 0.134rem;
  height: 0.134rem;
  background-color: rgba(80, 123, 253, 1);
  border-radius: 50%;
}


.bd20 {
  z-index: 338;
  position: absolute;
  left: 23.387rem;
  top: 5.254rem;
  width: 0.134rem;
  height: 0.134rem;
  background-color: rgba(80, 123, 253, 1);
  border-radius: 50%;
}

.bd21 {
  z-index: 336;
  position: absolute;
  left: 16.134rem;
  top: 5.254rem;
  width: 0.134rem;
  height: 0.134rem;
  background-color: rgba(80, 123, 253, 1);
  border-radius: 50%;
}


.layer22 {
  z-index: 125;
  height: 10.134rem;
  background-color: rgba(255, 255, 255, 1);
  align-self: center;
  margin-top: 0.587rem;
  width: 29.76rem;
}

.main10 {
  z-index: auto;
  width: 27.947rem;
  height: 0.8rem;
  margin: 0.667rem 0 0 0.854rem;
}

.txt10 {
  z-index: 193;
  width: 1.92rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.48rem;
  font-family: PingFang-SC-Bold;
  line-height: 0.667rem;
  text-align: left;
  margin-top: 0.054rem;
}

.word29 {
  z-index: 214;
  width: 0.747rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.373rem;
  line-height: 0.534rem;
  text-align: left;
  margin: 0.134rem 0 0 1.227rem;
}

.word30 {
  z-index: 215;
  width: 0.747rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 0.373rem;
  line-height: 0.534rem;
  text-align: left;
  margin: 0.134rem 0 0 0.774rem;
}

.info12 {
  z-index: 216;
  width: 0.747rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 0.373rem;
  line-height: 0.534rem;
  text-align: left;
  margin: 0.134rem 0 0 0.774rem;
}

.mod7 {
  z-index: 217;
  height: 0.8rem;
  border: 0.5px solid rgba(199, 199, 199, 1);
  background-color: rgba(255, 255, 255, 1);
  margin-left: 0.774rem;
  width: 5.627rem;
  justify-content: center;
  align-items: flex-end;
  padding-right: 0.187rem;
}

.bd24 {
  z-index: auto;
  width: 5.174rem;
  height: 0.534rem;
  justify-content: space-between;
}

.txt11 {
  z-index: 218;
  width: 4.454rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 0.373rem;
  line-height: 0.534rem;
  text-align: left;
}

.icon10 {
  z-index: 219;
  width: 0.427rem;
  height: 0.427rem;
  margin-top: 0.054rem;
}

.word31 {
  z-index: 194;
  width: 1.92rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.48rem;
  font-family: PingFang-SC-Bold;
  line-height: 0.667rem;
  text-align: left;
  margin: 0.054rem 0 0 1.254rem;
}

.word32 {
  z-index: 231;
  width: 0.747rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.373rem;
  line-height: 0.534rem;
  text-align: left;
  margin: 0.134rem 0 0 1.254rem;
}

.word33 {
  z-index: 232;
  width: 0.747rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 0.373rem;
  line-height: 0.534rem;
  text-align: left;
  margin: 0.134rem 0 0 0.774rem;
}

.word34 {
  z-index: 233;
  width: 0.747rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 0.373rem;
  line-height: 0.534rem;
  text-align: left;
  margin: 0.134rem 0 0 0.774rem;
}

.mod8 {
  z-index: 234;
  height: 0.8rem;
  border: 0.5px solid rgba(199, 199, 199, 1);
  background-color: rgba(255, 255, 255, 1);
  margin-left: 0.774rem;
  width: 5.627rem;
  justify-content: center;
  align-items: flex-end;
  padding-right: 0.187rem;
}

.section11 {
  z-index: auto;
  width: 5.174rem;
  height: 0.534rem;
  justify-content: space-between;
}

.txt12 {
  z-index: 235;
  width: 4.454rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 0.373rem;
  line-height: 0.534rem;
  text-align: left;
}

.icon11 {
  z-index: 236;
  width: 0.427rem;
  height: 0.427rem;
  margin-top: 0.054rem;
}

.main11 {
  z-index: auto;
  width: 27.947rem;
  height: 1.6rem;
  justify-content: space-between;
  margin: 0.56rem 0 0 0.854rem;
}

.section12 {
  z-index: 156;
  height: 1.6rem;
  background-color: rgba(247, 248, 250, 1);
  width: 13.334rem;
  justify-content: flex-start;
  align-items: flex-start;
  padding: 0.454rem 0 0 1.12rem;
}

.mod9 {
  z-index: auto;
  width: 9.867rem;
  height: 0.534rem;
}

.info13 {
  z-index: 158;
  width: 0.747rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.373rem;
  line-height: 0.534rem;
  text-align: left;
}

.word35 {
  z-index: 160;
  width: 0.747rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.373rem;
  line-height: 0.534rem;
  text-align: left;
  margin-left: 2.454rem;
}

.word36 {
  z-index: 162;
  width: 0.747rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.373rem;
  line-height: 0.534rem;
  text-align: left;
  margin-left: 5.174rem;
}

.section13 {
  z-index: 157;
  height: 1.6rem;
  background-color: rgba(247, 248, 250, 1);
  width: 13.36rem;
  justify-content: flex-start;
  align-items: flex-start;
  padding: 0.454rem 0 0 1.094rem;
}

.outer5 {
  z-index: auto;
  width: 9.92rem;
  height: 0.534rem;
}

.word37 {
  z-index: 159;
  width: 0.747rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.373rem;
  line-height: 0.534rem;
  text-align: left;
}

.word38 {
  z-index: 161;
  width: 0.747rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.373rem;
  line-height: 0.534rem;
  text-align: left;
  margin-left: 2.507rem;
}

.info14 {
  z-index: 163;
  width: 0.747rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.373rem;
  line-height: 0.534rem;
  text-align: center;
  margin-left: 5.174rem;
}

.main12 {
  z-index: auto;
  width: 23.947rem;
  height: 0.374rem;
  margin: 0.267rem 0 0 2.347rem;
}

.word39 {
  z-index: 164;
  width: 0.134rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.266rem;
  line-height: 0.374rem;
  text-align: left;
}

.info15 {
  z-index: 126;
  width: 1.6rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.266rem;
  line-height: 0.374rem;
  text-align: left;
  margin-left: 2.267rem;
}

.info16 {
  z-index: 136;
  width: 0.454rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.266rem;
  line-height: 0.374rem;
  text-align: left;
  margin-left: 4.88rem;
}

.word40 {
  z-index: 165;
  width: 0.134rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.266rem;
  line-height: 0.374rem;
  text-align: left;
  margin-left: 5.28rem;
}

.word41 {
  z-index: 127;
  width: 1.6rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.266rem;
  line-height: 0.374rem;
  text-align: left;
  margin-left: 2.267rem;
}

.txt13 {
  z-index: 137;
  width: 0.454rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.266rem;
  line-height: 0.374rem;
  text-align: left;
  margin-left: 4.88rem;
}

.main13 {
  z-index: auto;
  width: 28.027rem;
  height: 0.027rem;
  justify-content: space-between;
  margin: 0.374rem 0 0 0.88rem;
}

.outer6 {
  z-index: 146;
  width: 13.44rem;
  height: 0.027rem;
  background: url(https://lanhu.oss-cn-beijing.aliyuncs.com/SketchPng6a1425b29d394a9bfa36622c24af126dc4e63abce9afc0f0caf6ee2b8f63f747)
    100% no-repeat;
}

.outer7 {
  z-index: 147;
  width: 13.414rem;
  height: 0.027rem;
  background: url(https://lanhu.oss-cn-beijing.aliyuncs.com/SketchPng6dd4d8ec8ee12e99daf17310ad69f81b79806ed329969e91cd297038e08a4048)
    100% no-repeat;
}

.main14 {
  z-index: auto;
  width: 23.974rem;
  height: 0.374rem;
  margin: 0.32rem 0 0 2.32rem;
}

.info17 {
  z-index: 166;
  width: 0.16rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.266rem;
  line-height: 0.374rem;
  text-align: left;
}

.info18 {
  z-index: 128;
  width: 1.6rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.266rem;
  line-height: 0.374rem;
  text-align: left;
  margin-left: 2.267rem;
}

.word42 {
  z-index: 138;
  width: 0.454rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.266rem;
  line-height: 0.374rem;
  text-align: left;
  margin-left: 4.88rem;
}

.info19 {
  z-index: 167;
  width: 0.16rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.266rem;
  line-height: 0.374rem;
  text-align: left;
  margin-left: 5.227rem;
}

.word43 {
  z-index: 129;
  width: 1.6rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.266rem;
  line-height: 0.374rem;
  text-align: left;
  margin-left: 2.294rem;
}

.word44 {
  z-index: 139;
  width: 0.454rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.266rem;
  line-height: 0.374rem;
  text-align: left;
  margin-left: 4.88rem;
}

.main15 {
  z-index: auto;
  width: 28.027rem;
  height: 0.027rem;
  justify-content: space-between;
  margin: 0.374rem 0 0 0.88rem;
}

.bd25 {
  z-index: 148;
  width: 13.44rem;
  height: 0.027rem;
  background: url(https://lanhu.oss-cn-beijing.aliyuncs.com/SketchPng6a1425b29d394a9bfa36622c24af126dc4e63abce9afc0f0caf6ee2b8f63f747)
    100% no-repeat;
}

.bd26 {
  z-index: 149;
  width: 13.414rem;
  height: 0.027rem;
  background: url(https://lanhu.oss-cn-beijing.aliyuncs.com/SketchPng6dd4d8ec8ee12e99daf17310ad69f81b79806ed329969e91cd297038e08a4048)
    100% no-repeat;
}

.main16 {
  z-index: auto;
  width: 23.84rem;
  height: 0.374rem;
  margin: 0.32rem 0 0 2.32rem;
}

.word45 {
  z-index: 168;
  width: 0.16rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.266rem;
  line-height: 0.374rem;
  text-align: left;
}

.word46 {
  z-index: 130;
  width: 1.6rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.266rem;
  line-height: 0.374rem;
  text-align: left;
  margin-left: 2.267rem;
}

.word47 {
  z-index: 140;
  width: 0.32rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.266rem;
  line-height: 0.374rem;
  text-align: left;
  margin-left: 4.88rem;
}

.word48 {
  z-index: 169;
  width: 0.16rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.266rem;
  line-height: 0.374rem;
  text-align: left;
  margin-left: 5.36rem;
}

.info20 {
  z-index: 131;
  width: 1.6rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.266rem;
  line-height: 0.374rem;
  text-align: left;
  margin-left: 2.294rem;
}

.word49 {
  z-index: 141;
  width: 0.32rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.266rem;
  line-height: 0.374rem;
  text-align: left;
  margin-left: 4.88rem;
}

.main17 {
  z-index: auto;
  width: 28.027rem;
  height: 0.027rem;
  justify-content: space-between;
  margin: 0.374rem 0 0 0.88rem;
}

.main18 {
  z-index: 150;
  width: 13.44rem;
  height: 0.027rem;
  background: url(https://lanhu.oss-cn-beijing.aliyuncs.com/SketchPng6a1425b29d394a9bfa36622c24af126dc4e63abce9afc0f0caf6ee2b8f63f747)
    100% no-repeat;
}

.main19 {
  z-index: 151;
  width: 13.414rem;
  height: 0.027rem;
  background: url(https://lanhu.oss-cn-beijing.aliyuncs.com/SketchPng6dd4d8ec8ee12e99daf17310ad69f81b79806ed329969e91cd297038e08a4048)
    100% no-repeat;
}

.main20 {
  z-index: auto;
  width: 23.84rem;
  height: 0.374rem;
  margin: 0.294rem 0 0 2.32rem;
}

.info21 {
  z-index: 170;
  width: 0.16rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.266rem;
  line-height: 0.374rem;
  text-align: left;
}

.word50 {
  z-index: 132;
  width: 1.6rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.266rem;
  line-height: 0.374rem;
  text-align: left;
  margin-left: 2.267rem;
}

.txt14 {
  z-index: 142;
  width: 0.32rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.266rem;
  line-height: 0.374rem;
  text-align: left;
  margin-left: 4.88rem;
}

.txt15 {
  z-index: 171;
  width: 0.16rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.266rem;
  line-height: 0.374rem;
  text-align: left;
  margin-left: 5.36rem;
}

.word51 {
  z-index: 133;
  width: 1.6rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.266rem;
  line-height: 0.374rem;
  text-align: left;
  margin-left: 2.294rem;
}

.txt16 {
  z-index: 143;
  width: 0.32rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.266rem;
  line-height: 0.374rem;
  text-align: left;
  margin-left: 4.88rem;
}

.main21 {
  z-index: auto;
  width: 28.027rem;
  height: 0.027rem;
  justify-content: space-between;
  margin: 0.4rem 0 0 0.88rem;
}

.mod10 {
  z-index: 152;
  width: 13.44rem;
  height: 0.027rem;
  background: url(https://lanhu.oss-cn-beijing.aliyuncs.com/SketchPng6a1425b29d394a9bfa36622c24af126dc4e63abce9afc0f0caf6ee2b8f63f747)
    100% no-repeat;
}

.mod11 {
  z-index: 153;
  width: 13.414rem;
  height: 0.027rem;
  background: url(https://lanhu.oss-cn-beijing.aliyuncs.com/SketchPng6dd4d8ec8ee12e99daf17310ad69f81b79806ed329969e91cd297038e08a4048)
    100% no-repeat;
}

.main22 {
  z-index: auto;
  width: 23.84rem;
  height: 0.374rem;
  margin: 0.294rem 0 0 2.32rem;
}

.txt17 {
  z-index: 172;
  width: 0.16rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.266rem;
  line-height: 0.374rem;
  text-align: left;
}

.info22 {
  z-index: 134;
  width: 1.6rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.266rem;
  line-height: 0.374rem;
  text-align: left;
  margin-left: 2.267rem;
}

.word52 {
  z-index: 144;
  width: 0.32rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.266rem;
  line-height: 0.374rem;
  text-align: left;
  margin-left: 4.88rem;
}

.word53 {
  z-index: 173;
  width: 0.16rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.266rem;
  line-height: 0.374rem;
  text-align: left;
  margin-left: 5.36rem;
}

.info23 {
  z-index: 135;
  width: 1.6rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.266rem;
  line-height: 0.374rem;
  text-align: left;
  margin-left: 2.294rem;
}

.info24 {
  z-index: 145;
  width: 0.32rem;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.266rem;
  line-height: 0.374rem;
  text-align: left;
  margin-left: 4.88rem;
}

.main23 {
  z-index: auto;
  width: 28.027rem;
  height: 0.027rem;
  justify-content: space-between;
  margin: 0.507rem 0 0 0.88rem;
}

.page {
  z-index: 1;
  position: relative;
  width: 100vw;
  height: 121.16vw;
  overflow: hidden;
}

.section1 {
  z-index: 2;
  height: 121.16vw;
  background-color: rgba(247, 248, 250, 1);
  width: 100vw;
  justify-content: center;
  align-items: flex-end;
  padding-right: 1.56vw;
}

.mod1 {
  z-index: auto;
  width: 96.55vw;
  height: 116.67vw;
}

.layer1 {
  z-index: auto;
  width: 96.38vw;
  height: 7.78vw;
  justify-content: space-between;
}

.section2 {
  z-index: 3;
  height: 7.78vw;
  background-color: rgba(255, 255, 255, 1);
  width: 23.49vw;
  justify-content: flex-end;
}

.main1 {
  z-index: auto;
  width: 23.49vw;
  height: 6.14vw;
}

.main2 {
  z-index: auto;
  width: 8.3vw;
  height: 1.73vw;
  margin-left: 1.82vw;
  justify-content: space-between;
}

.mod2 {
  z-index: 260;
  width: 0.87vw;
  height: 0.87vw;
  border-radius: 50%;
  background: url(https://lanhu.oss-cn-beijing.aliyuncs.com/SketchPngc3ded468654290144abc293565957bd3e11ad3da7f6f3cc176aa4530f63fa506) -0.18vw -0.18vw
    no-repeat;
  background-size: 1.2vw 1.2vw;
  margin-top: 0.44vw;
}

.info1 {
  z-index: 183;
  width: 6.05vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 1.2vw;
  line-height: 1.73vw;
  text-align: center;
}

.main3 {
  z-index: auto;
  width: 18.23vw;
  height: 2.16vw;
  margin: 0.6vw 0 0 4.05vw;
}

.word1 {
  z-index: 190;
  width: 3.8vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 1.55vw;
  font-family: PingFang-SC-Bold;
  line-height: 2.16vw;
  text-align: left;
}

.word2 {
  z-index: 253;
  width: 2.6vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 0.86vw;
  line-height: 1.21vw;
  text-align: left;
  margin: 0.43vw 0 0 6.13vw;
}

.icon1 {
  z-index: 264;
  width: 0.95vw;
  height: 0.61vw;
  margin: 0.77vw 0 0 0.86vw;
}

.info2 {
  z-index: 252;
  width: 3.03vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 1.2vw;
  line-height: 1.73vw;
  text-align: left;
  margin: 0.17vw 0 0 0.86vw;
}

.main4 {
  z-index: 179;
  width: 23.49vw;
  height: 0.35vw;
  background-color: rgba(58, 133, 255, 1);
  align-self: center;
  margin-top: 1.3vw;
}

.section3 {
  z-index: 176;
  height: 7.78vw;
  background-color: rgba(255, 255, 255, 1);
  width: 23.49vw;
  justify-content: flex-end;
}

.layer2 {
  z-index: auto;
  width: 23.49vw;
  height: 6.14vw;
}

.bd1 {
  z-index: auto;
  width: 11.58vw;
  height: 1.73vw;
  margin-left: 1.82vw;
  justify-content: space-between;
}

.section4 {
  z-index: 261;
  width: 0.87vw;
  height: 0.87vw;
  border-radius: 50%;
  background: url(https://lanhu.oss-cn-beijing.aliyuncs.com/SketchPng9240b430dce1915d949da3374c547e66fdc6f07f5e4d5d3a8c6949218db3f189) -0.18vw -0.18vw
    no-repeat;
  background-size: 1.2vw 1.2vw;
  margin-top: 0.44vw;
}

.word3 {
  z-index: 187;
  width: 9.33vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 1.2vw;
  line-height: 1.73vw;
  text-align: left;
}

.bd2 {
  z-index: auto;
  width: 18.23vw;
  height: 2.16vw;
  margin: 0.6vw 0 0 4.05vw;
}

.word4 {
  z-index: 249;
  width: 6.05vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 1.2vw;
  font-family: PingFang-SC-Bold;
  line-height: 2.16vw;
  text-align: left;
}

.info3 {
  z-index: 254;
  width: 2.6vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 0.86vw;
  line-height: 1.21vw;
  text-align: left;
  margin: 0.43vw 0 0 3.88vw;
}

.icon2 {
  z-index: 265;
  width: 0.95vw;
  height: 0.61vw;
  margin: 0.77vw 0 0 0.86vw;
}

.txt1 {
  z-index: 257;
  width: 3.03vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 1.2vw;
  line-height: 1.73vw;
  text-align: left;
  margin: 0.17vw 0 0 0.86vw;
}

.bd3 {
  z-index: 180;
  width: 23.49vw;
  height: 0.35vw;
  background-color: rgba(109, 116, 255, 1);
  align-self: center;
  margin-top: 1.3vw;
}

.section5 {
  z-index: 177;
  height: 7.78vw;
  background-color: rgba(255, 255, 255, 1);
  width: 23.49vw;
  justify-content: flex-end;
}

.bd4 {
  z-index: auto;
  width: 23.49vw;
  height: 6.14vw;
}

.box1 {
  z-index: auto;
  width: 9.5vw;
  height: 1.73vw;
  margin-left: 1.82vw;
  justify-content: space-between;
}

.mod3 {
  z-index: 262;
  width: 0.87vw;
  height: 0.87vw;
  border-radius: 50%;
  background: url(https://lanhu.oss-cn-beijing.aliyuncs.com/SketchPngaa2498c6b2a9f641a8b1603460ca2fc89fae741316b609831ff75619669d342d) -0.18vw -0.18vw
    no-repeat;
  background-size: 1.2vw 1.2vw;
  margin-top: 0.44vw;
}

.txt2 {
  z-index: 188;
  width: 7.26vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 1.2vw;
  line-height: 1.73vw;
  text-align: left;
}

.box2 {
  z-index: auto;
  width: 18.14vw;
  height: 2.16vw;
  margin: 0.6vw 0 0 4.05vw;
}

.info4 {
  z-index: 250;
  width: 1.9vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 1.55vw;
  font-family: PingFang-SC-Bold;
  line-height: 2.16vw;
  text-align: left;
}

.word5 {
  z-index: 255;
  width: 2.6vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 0.86vw;
  line-height: 1.21vw;
  text-align: left;
  margin: 0.43vw 0 0 7.94vw;
}

.icon3 {
  z-index: 266;
  width: 0.95vw;
  height: 0.61vw;
  margin: 0.77vw 0 0 0.86vw;
}

.word6 {
  z-index: 258;
  width: 3.03vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 1.2vw;
  line-height: 1.73vw;
  text-align: left;
  margin: 0.17vw 0 0 0.86vw;
}

.box3 {
  z-index: 181;
  width: 23.49vw;
  height: 0.35vw;
  background-color: rgba(71, 215, 223, 1);
  align-self: center;
  margin-top: 1.3vw;
}

.section6 {
  z-index: 178;
  height: 7.78vw;
  background-color: rgba(255, 255, 255, 1);
  width: 23.49vw;
  justify-content: flex-end;
}

.layer3 {
  z-index: auto;
  width: 23.49vw;
  height: 6.14vw;
}

.bd5 {
  z-index: auto;
  width: 13.99vw;
  height: 1.73vw;
  margin-left: 1.82vw;
  justify-content: space-between;
}

.bd6 {
  z-index: 263;
  width: 0.87vw;
  height: 0.87vw;
  border-radius: 50%;
  background: url(https://lanhu.oss-cn-beijing.aliyuncs.com/SketchPng95ba6b75dfecf2563cb774f721f652fc099ef2e0f4cff514d561b5a10f746b29) -0.18vw -0.18vw
    no-repeat;
  background-size: 1.2vw 1.2vw;
  margin-top: 0.44vw;
}

.info5 {
  z-index: 189;
  width: 11.75vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 1.2vw;
  line-height: 1.73vw;
  text-align: left;
}

.bd7 {
  z-index: auto;
  width: 18.14vw;
  height: 2.16vw;
  margin: 0.6vw 0 0 4.05vw;
}

.word7 {
  z-index: 251;
  width: 5.1vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 1.55vw;
  font-family: PingFang-SC-Bold;
  line-height: 2.16vw;
  text-align: left;
}

.word8 {
  z-index: 256;
  width: 2.6vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 0.86vw;
  line-height: 1.21vw;
  text-align: left;
  margin: 0.43vw 0 0 4.74vw;
}

.icon4 {
  z-index: 267;
  width: 0.95vw;
  height: 0.61vw;
  margin: 0.77vw 0 0 0.86vw;
}

.txt3 {
  z-index: 259;
  width: 3.03vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 1.2vw;
  line-height: 1.73vw;
  text-align: left;
  margin: 0.17vw 0 0 0.86vw;
}

.bd8 {
  z-index: 182;
  width: 23.49vw;
  height: 0.35vw;
  background-color: rgba(255, 173, 96, 1);
  align-self: center;
  margin-top: 1.3vw;
}

.layer4 {
  z-index: auto;
  width: 96.38vw;
  height: 10.45vw;
  margin-top: 2.08vw;
  justify-content: space-between;
}

.box4 {
  z-index: 4;
  height: 10.45vw;
  background-color: rgba(255, 255, 255, 1);
  width: 31.35vw;
  justify-content: center;
  align-items: flex-start;
  padding-left: 3.46vw;
}

.layer5 {
  z-index: auto;
  width: 16.24vw;
  height: 5.19vw;
  justify-content: space-between;
}

.img1 {
  z-index: 268;
  width: 5.01vw;
  height: 5.01vw;
  margin-top: 0.18vw;
}

.outer1 {
  z-index: auto;
  width: 7.95vw;
  height: 5.19vw;
}

.word9 {
  z-index: 184;
  width: 6.91vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 1.2vw;
  line-height: 1.73vw;
  text-align: left;
  align-self: flex-start;
}

.word10 {
  z-index: 191;
  width: 7.95vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 1.55vw;
  font-family: PingFang-SC-Bold;
  line-height: 2.16vw;
  text-align: left;
  align-self: center;
  margin-top: 1.3vw;
}

.box5 {
  z-index: 174;
  height: 10.45vw;
  background-color: rgba(255, 255, 255, 1);
  width: 31.44vw;
  justify-content: center;
  align-items: flex-start;
  padding-left: 4.15vw;
}

.bd9 {
  z-index: auto;
  width: 15.2vw;
  height: 5.19vw;
  justify-content: space-between;
}

.img2 {
  z-index: 296;
  width: 5.01vw;
  height: 5.01vw;
  margin-top: 0.18vw;
}

.layer6 {
  z-index: auto;
  width: 6.91vw;
  height: 5.19vw;
}

.info6 {
  z-index: 185;
  width: 6.91vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 1.2vw;
  line-height: 1.73vw;
  text-align: left;
  align-self: center;
}

.word11 {
  z-index: 247;
  width: 9.67vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 1.55vw;
  font-family: PingFang-SC-Bold;
  line-height: 2.16vw;
  text-align: left;
  align-self: flex-start;
  margin-top: 1.3vw;
}

.box6 {
  z-index: 175;
  height: 10.45vw;
  background-color: rgba(255, 255, 255, 1);
  width: 31.35vw;
  justify-content: center;
  align-items: flex-start;
  padding-left: 3.98vw;
}

.main5 {
  z-index: auto;
  width: 15.2vw;
  height: 5.19vw;
  justify-content: space-between;
}

.img3 {
  z-index: 312;
  width: 5.01vw;
  height: 5.01vw;
  margin-top: 0.18vw;
}

.layer7 {
  z-index: auto;
  width: 6.91vw;
  height: 5.19vw;
}

.txt4 {
  z-index: 186;
  width: 6.91vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 1.2vw;
  line-height: 1.73vw;
  text-align: left;
  align-self: center;
}

.word12 {
  z-index: 248;
  width: 9.62vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 1.55vw;
  font-family: PingFang-SC-Bold;
  line-height: 2.16vw;
  text-align: left;
  align-self: flex-start;
  margin-top: 1.3vw;
}

.layer8 {
  z-index: auto;
  width: 96.55vw;
  height: 10.45vw;
  margin-top: 1.99vw;
  justify-content: space-between;
}

.bd10 {
  z-index: auto;
  width: 7.52vw;
  height: 1.73vw;
  justify-content: space-between;
  margin: 2.5vw 0 0 3.19vw;
}

.word13 {
  z-index: 64;
  width: 6.05vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(255, 255, 255, 1);
  font-size: 1.2vw;
  line-height: 1.73vw;
  text-align: left;
}

.icon5 {
  z-index: 68;
  width: 0.44vw;
  height: 0.78vw;
  margin-top: 0.44vw;
}

.bd11 {
  z-index: auto;
  width: 2.42vw;
  height: 2.77vw;
  margin: 0.94vw 0 0 3.19vw;
}

.word14 {
  z-index: 60;
  width: 8.42vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(255, 255, 255, 1);
  font-size: 1.98vw;
  font-family: PingFang-SC-Bold;
  line-height: 2.77vw;
  text-align: left;
}


.layer9 {
  z-index: auto;
  width: 8.73vw;
  height: 1.73vw;
  justify-content: space-between;
  margin: 2.5vw 0 0 3.19vw;
}

.txt5 {
  z-index: 66;
  width: 7.26vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(255, 255, 255, 1);
  font-size: 1.2vw;
  line-height: 1.73vw;
  text-align: left;
}

.label1 {
  z-index: 69;
  width: 0.44vw;
  height: 0.78vw;
  margin-top: 0.44vw;
}

.layer10 {
  z-index: auto;
  width: 1.21vw;
  height: 2.77vw;
  margin: 0.94vw 0 0 3.19vw;
}

.info7 {
  z-index: 62;
  width: 8.21vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(255, 255, 255, 1);
  font-size: 1.98vw;
  font-family: PingFang-SC-Bold;
  line-height: 2.77vw;
  text-align: left;
}


.group4 {
  z-index: auto;
  width: 5.1vw;
  height: 1.73vw;
  justify-content: space-between;
  margin: 2.5vw 0 0 3.19vw;
}

.word15 {
  z-index: 65;
  width: 3.63vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(255, 255, 255, 1);
  font-size: 1.2vw;
  line-height: 1.73vw;
  text-align: left;
}

.label2 {
  z-index: 70;
  width: 0.44vw;
  height: 0.78vw;
  margin-top: 0.44vw;
}

.group5 {
  z-index: auto;
  width: 2.42vw;
  height: 2.77vw;
  margin: 0.94vw 0 0 3.28vw;
}

.txt6 {
  z-index: 61;
  width: 8.42vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(255, 255, 255, 1);
  font-size: 1.98vw;
  font-family: PingFang-SC-Bold;
  line-height: 2.77vw;
  text-align: left;
}

.layer11 {
  z-index: auto;
  width: 7.52vw;
  height: 1.73vw;
  justify-content: space-between;
  margin: 2.5vw 0 0 3.19vw;
}

.word16 {
  z-index: 67;
  width: 6.05vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(255, 255, 255, 1);
  font-size: 1.2vw;
  line-height: 1.73vw;
  text-align: left;
}

.label3 {
  z-index: 71;
  width: 0.44vw;
  height: 0.78vw;
  margin-top: 0.44vw;
}

.layer12 {
  z-index: auto;
  width: 1.21vw;
  height: 2.77vw;
  margin: 0.94vw 0 0 3.19vw;
}

.txt7 {
  z-index: 63;
  width: 8.21vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(255, 255, 255, 1);
  font-size: 1.98vw;
  font-family: PingFang-SC-Bold;
  line-height: 2.77vw;
  text-align: left;
}

.layer13 {
  z-index: auto;
  width: 96.38vw;
  height: 10.45vw;
  margin-top: 1.9vw;
  justify-content: space-between;
}

.mod4 {
  z-index: 73;
  height: 10.45vw;
  background-color: rgba(255, 255, 255, 1);
  width: 31.35vw;
  justify-content: center;
  align-items: flex-end;
  padding-right: 5.88vw;
}

.box7 {
  z-index: auto;
  width: 20.35vw;
  height: 7.35vw;
}

.group7 {
  z-index: auto;
  width: 3.46vw;
  height: 7.26vw;
}

.label4 {
  z-index: 76;
  width: 2.25vw;
  height: 2.85vw;
  align-self: center;
}

.txt8 {
  z-index: 83;
  width: 3.46vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 0.86vw;
  line-height: 1.21vw;
  text-align: center;
  align-self: center;
  margin-top: 1.13vw;
}

.txt9 {
  z-index: 89;
  width: 3.68vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 1.38vw;
  font-family: DINAlternate-Bold;
  line-height: 1.65vw;
  text-align: center;
  align-self: center;
  margin-top: 0.44vw;
}

.group8 {
  z-index: 95;
  width: 0.09vw;
  height: 7.35vw;
  background: url(https://lanhu.oss-cn-beijing.aliyuncs.com/SketchPng36641d03fb8bdf43a37b773993ef070e8e934c6e82a7716dd2bcc5eef400a4ca)
    100% no-repeat;
  margin-left: 6.05vw;
}

.group9 {
  z-index: auto;
  width: 4.32vw;
  height: 7.17vw;
  margin: 0.08vw 0 0 5.44vw;
}

.icon6 {
  z-index: 98;
  width: 2.42vw;
  height: 2.77vw;
  align-self: center;
}

.word17 {
  z-index: 86;
  width: 4.32vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 0.86vw;
  line-height: 1.21vw;
  text-align: center;
  align-self: center;
  margin-top: 1.13vw;
}

.word18 {
  z-index: 92;
  width: 4.08vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 1.38vw;
  font-family: DINAlternate-Bold;
  line-height: 1.65vw;
  text-align: center;
  align-self: center;
  margin-top: 0.44vw;
}

.mod5 {
  z-index: 74;
  height: 10.45vw;
  background-color: rgba(255, 255, 255, 1);
  width: 31.35vw;
  justify-content: center;
  align-items: flex-end;
  padding-right: 5.45vw;
}

.wrap1 {
  z-index: auto;
  width: 21.21vw;
  height: 7.35vw;
}

.layer14 {
  z-index: auto;
  width: 4.32vw;
  height: 7.17vw;
  margin-top: 0.09vw;
}

.label5 {
  z-index: 104;
  width: 2.85vw;
  height: 2.77vw;
  align-self: center;
}

.word19 {
  z-index: 84;
  width: 4.32vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 0.86vw;
  line-height: 1.21vw;
  text-align: center;
  align-self: center;
  margin-top: 1.13vw;
}

.info8 {
  z-index: 90;
  width: 3.68vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 1.38vw;
  font-family: DINAlternate-Bold;
  line-height: 1.65vw;
  text-align: center;
  align-self: center;
  margin-top: 0.44vw;
}

.layer15 {
  z-index: 96;
  width: 0.09vw;
  height: 7.35vw;
  background: url(https://lanhu.oss-cn-beijing.aliyuncs.com/SketchPng36641d03fb8bdf43a37b773993ef070e8e934c6e82a7716dd2bcc5eef400a4ca)
    100% no-repeat;
  margin-left: 5.62vw;
}

.layer16 {
  z-index: auto;
  width: 5.19vw;
  height: 7.17vw;
  margin: 0.08vw 0 0 5vw;
}

.icon7 {
  z-index: 108;
  width: 2.68vw;
  height: 2.77vw;
  align-self: center;
}

.word20 {
  z-index: 87;
  width: 5.19vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 0.86vw;
  line-height: 1.21vw;
  text-align: center;
  align-self: center;
  margin-top: 1.13vw;
}

.word21 {
  z-index: 93;
  width: 4.08vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 1.38vw;
  font-family: DINAlternate-Bold;
  line-height: 1.65vw;
  text-align: center;
  align-self: center;
  margin-top: 0.44vw;
}

.mod6 {
  z-index: 75;
  height: 10.45vw;
  background-color: rgba(255, 255, 255, 1);
  width: 31.35vw;
  justify-content: center;
  align-items: flex-end;
  padding-right: 5.45vw;
}

.outer2 {
  z-index: auto;
  width: 21.21vw;
  height: 7.35vw;
}

.layer17 {
  z-index: auto;
  width: 4.32vw;
  height: 7.17vw;
  margin-top: 0.09vw;
}

.icon8 {
  z-index: 113;
  width: 2.94vw;
  height: 2.77vw;
  align-self: center;
}

.word22 {
  z-index: 85;
  width: 4.32vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 0.86vw;
  line-height: 1.21vw;
  text-align: center;
  align-self: center;
  margin-top: 1.13vw;
}

.word23 {
  z-index: 91;
  width: 3.68vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 1.38vw;
  font-family: DINAlternate-Bold;
  line-height: 1.65vw;
  text-align: center;
  align-self: center;
  margin-top: 0.44vw;
}

.layer18 {
  z-index: 97;
  width: 0.09vw;
  height: 7.35vw;
  background: url(https://lanhu.oss-cn-beijing.aliyuncs.com/SketchPng36641d03fb8bdf43a37b773993ef070e8e934c6e82a7716dd2bcc5eef400a4ca)
    100% no-repeat;
  margin-left: 5.62vw;
}

.layer19 {
  z-index: auto;
  width: 5.19vw;
  height: 7.26vw;
  margin-left: 5.01vw;
}

.label6 {
  z-index: 118;
  width: 2.68vw;
  height: 2.85vw;
  align-self: center;
}

.info9 {
  z-index: 88;
  width: 5.19vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 0.86vw;
  line-height: 1.21vw;
  text-align: center;
  align-self: center;
  margin-top: 1.13vw;
}

.word24 {
  z-index: 94;
  width: 4.08vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 1.38vw;
  font-family: DINAlternate-Bold;
  line-height: 1.65vw;
  text-align: center;
  align-self: center;
  margin-top: 0.44vw;
}

.layer20 {
  z-index: 124;
  height: 34.98vw;
  background-color: rgba(255, 255, 255, 1);
  align-self: center;
  margin-top: 1.9vw;
  width: 96.38vw;
  justify-content: flex-end;
  padding-bottom: 1.21vw;
  align-items: center;
}

.main6 {
  z-index: auto;
  width: 90.94vw;
  height: 32.3vw;
}

.section7 {
  z-index: auto;
  width: 90.85vw;
  height: 2.6vw;
  margin-left: 0.09vw;
}

.word25 {
  z-index: 192;
  width: 6.22vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 1.55vw;
  font-family: PingFang-SC-Bold;
  line-height: 2.16vw;
  text-align: left;
  margin-top: 0.26vw;
}

.word26 {
  z-index: 195;
  width: 6.22vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 1.55vw;
  line-height: 2.16vw;
  text-align: left;
  margin: 0.25vw 0 0 3.62vw;
}

.info10 {
  z-index: 197;
  width: 2.42vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 1.2vw;
  line-height: 1.73vw;
  text-align: left;
  margin: 0.43vw 0 0 41.79vw;
}

.info11 {
  z-index: 198;
  width: 2.42vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 1.2vw;
  line-height: 1.73vw;
  text-align: left;
  margin: 0.43vw 0 0 2.5vw;
}

.word27 {
  z-index: 199;
  width: 2.42vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 1.2vw;
  line-height: 1.73vw;
  text-align: left;
  margin: 0.43vw 0 0 2.5vw;
}

.box8 {
  z-index: 200;
  height: 2.6vw;
  border: 0.5px solid rgba(199, 199, 199, 1);
  background-color: rgba(255, 255, 255, 1);
  margin-left: 2.51vw;
  width: 18.23vw;
  justify-content: center;
  align-items: flex-end;
  padding-right: 0.61vw;
}

.outer3 {
  z-index: auto;
  width: 16.76vw;
  height: 1.73vw;
  justify-content: space-between;
}

.word28 {
  z-index: 201;
  width: 14.43vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 1.2vw;
  line-height: 1.73vw;
  text-align: left;
}

.icon9 {
  z-index: 202;
  width: 1.39vw;
  height: 1.39vw;
  margin-top: 0.18vw;
}

.section8 {
  z-index: 323;
  width: 3.29vw;
  height: 0.35vw;
  border-radius: 2px;
  background-color: rgba(58, 133, 255, 1);
  align-self: flex-start;
  margin: 0.43vw 0 0 1.55vw;
}

.section9 {
  z-index: 324;
  height: 27.03vw;
  background: url(https://lanhu.oss-cn-beijing.aliyuncs.com/SketchPng95b28cdf82d1c1561e78b0f1afb0332dcd3acbaa90f31f32ec20b5432b592e23)
    100% no-repeat;
  align-self: center;
  margin-top: 1.9vw;
  width: 90.85vw;
  justify-content: flex-end;
  align-items: flex-start;
  position: relative;
  padding: 0 0 5.44vw 43.17vw;
}

.bd12 {
  z-index: 325;
  width: 0.09vw;
  height: 13.91vw;
  background: url(https://lanhu.oss-cn-beijing.aliyuncs.com/SketchPng80a8efed3ddb6c2215cba1fd9de5bfbb82b3123789fb2a3a4ad5b3039b8eb281)
    100% no-repeat;
}

.bd13 {
  z-index: 330;
  position: absolute;
  left: 17.19vw;
  top: 7.69vw;
  width: 72.89vw;
  height: 0.09vw;
  background: url(https://lanhu.oss-cn-beijing.aliyuncs.com/SketchPng57d566b40377a712f7935d911f4c351a8700b14f27161ff4b468c50d2fea7666)
    100% no-repeat;
}

.bd14 {
  z-index: 340;
  height: 4.41vw;
  border-radius: 3px;
  background-color: rgba(0, 0, 0, 0.8);
  width: 6.22vw;
  justify-content: flex-end;
  align-items: flex-start;
  position: absolute;
  left: 45.17vw;
  top: 10.02vw;
  padding: 0 0 0.86vw 1.12vw;
}

.outer4 {
  z-index: 341;
  width: 0.7vw;
  height: 0.7vw;
  background-color: rgba(80, 123, 253, 1);
  border-radius: 50%;
}

.infoBox1 {
  z-index: 342;
  position: absolute;
  left: 1.13vw;
  top: 0.52vw;
  width: 3.63vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(255, 255, 255, 1);
  font-size: 1.2vw;
  line-height: 1.73vw;
  text-align: left;
}

.bd15 {
  z-index: 334;
  position: absolute;
  left: 24.88vw;
  top: 10.54vw;
  width: 0.44vw;
  height: 0.44vw;
  background-color: rgba(80, 123, 253, 1);
  border-radius: 50%;
}



.main7 {
  z-index: auto;
  width: 0.44vw;
  height: 0.44vw;
  margin: 5.09vw 0 0 13.55vw;
}

.section10 {
  z-index: 335;
  width: 0.44vw;
  height: 0.44vw;
  background-color: rgba(80, 123, 253, 1);
  border-radius: 50%;
}

.main8 {
  z-index: auto;
  width: 22.54vw;
  height: 0.7vw;
  justify-content: space-between;
  margin: -4.66vw 0 0 25.64vw;
}

.group10 {
  z-index: 332;
  width: 0.7vw;
  height: 0.7vw;
  background-color: rgba(80, 123, 253, 1);
  border-radius: 50%;
}

.group11 {
  z-index: 337;
  width: 0.44vw;
  height: 0.44vw;
  background-color: rgba(80, 123, 253, 1);
  border-radius: 50%;
  margin-top: 0.18vw;
}

.main9 {
  z-index: auto;
  width: 0.44vw;
  height: 0.44vw;
  margin: -1.38vw 0 0 68.3vw;
}

.layer21 {
  z-index: 339;
  width: 0.44vw;
  height: 0.44vw;
  background-color: rgba(80, 123, 253, 1);
  border-radius: 50%;
}

.bd18 {
  z-index: 333;
  position: absolute;
  left: 16.93vw;
  top: 14.43vw;
  width: 0.44vw;
  height: 0.44vw;
  background-color: rgba(80, 123, 253, 1);
  border-radius: 50%;
}


.bd20 {
  z-index: 338;
  position: absolute;
  left: 75.74vw;
  top: 17.02vw;
  width: 0.44vw;
  height: 0.44vw;
  background-color: rgba(80, 123, 253, 1);
  border-radius: 50%;
}

.bd21 {
  z-index: 336;
  position: absolute;
  left: 52.25vw;
  top: 17.02vw;
  width: 0.44vw;
  height: 0.44vw;
  background-color: rgba(80, 123, 253, 1);
  border-radius: 50%;
}

.layer22 {
  z-index: 125;
  height: 32.82vw;
  background-color: rgba(255, 255, 255, 1);
  align-self: center;
  margin-top: 1.9vw;
  width: 96.38vw;
  flex-direction: revert;
}

.main10 {
  z-index: auto;
  width: 90.51vw;
  height: 2.6vw;
  margin: 2.15vw 0 0 2.76vw;
}

.txt10 {
  z-index: 193;
  width: 6.22vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 1.55vw;
  font-family: PingFang-SC-Bold;
  line-height: 2.16vw;
  text-align: left;
  margin-top: 0.18vw;
}

.word29 {
  z-index: 214;
  width: 2.42vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 1.2vw;
  line-height: 1.73vw;
  text-align: left;
  margin: 0.43vw 0 0 3.97vw;
}

.word30 {
  z-index: 215;
  width: 2.42vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 1.2vw;
  line-height: 1.73vw;
  text-align: left;
  margin: 0.43vw 0 0 2.5vw;
}

.info12 {
  z-index: 216;
  width: 2.42vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 1.2vw;
  line-height: 1.73vw;
  text-align: left;
  margin: 0.43vw 0 0 2.5vw;
}

.mod7 {
  z-index: 217;
  height: 2.6vw;
  border: 0.5px solid rgba(199, 199, 199, 1);
  background-color: rgba(255, 255, 255, 1);
  margin-left: 2.51vw;
  width: 18.23vw;
  justify-content: center;
  align-items: flex-end;
  padding-right: 0.61vw;
}

.bd24 {
  z-index: auto;
  width: 16.76vw;
  height: 1.73vw;
  justify-content: space-between;
}

.txt11 {
  z-index: 218;
  width: 14.43vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 1.2vw;
  line-height: 1.73vw;
  text-align: left;
}

.icon10 {
  z-index: 219;
  width: 1.39vw;
  height: 1.39vw;
  margin-top: 0.18vw;
}

.word31 {
  z-index: 194;
  width: 6.22vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 1.55vw;
  font-family: PingFang-SC-Bold;
  line-height: 2.16vw;
  text-align: left;
  margin: 0.17vw 0 0 4.05vw;
}

.word32 {
  z-index: 231;
  width: 2.42vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 1.2vw;
  line-height: 1.73vw;
  text-align: left;
  margin: 0.43vw 0 0 4.05vw;
}

.word33 {
  z-index: 232;
  width: 2.42vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 1.2vw;
  line-height: 1.73vw;
  text-align: left;
  margin: 0.43vw 0 0 2.5vw;
}

.word34 {
  z-index: 233;
  width: 2.42vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 1.2vw;
  line-height: 1.73vw;
  text-align: left;
  margin: 0.43vw 0 0 2.5vw;
}

.mod8 {
  z-index: 234;
  height: 2.6vw;
  border: 0.5px solid rgba(199, 199, 199, 1);
  background-color: rgba(255, 255, 255, 1);
  margin-left: 2.51vw;
  width: 18.23vw;
  justify-content: center;
  align-items: flex-end;
  padding-right: 0.61vw;
}

.section11 {
  z-index: auto;
  width: 16.76vw;
  height: 1.73vw;
  justify-content: space-between;
}

.txt12 {
  z-index: 235;
  width: 14.43vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(144, 156, 164, 1);
  font-size: 1.2vw;
  line-height: 1.73vw;
  text-align: left;
}

.icon11 {
  z-index: 236;
  width: 1.39vw;
  height: 1.39vw;
  margin-top: 0.18vw;
}

.main11 {
  z-index: auto;
  width: 90.51vw;
  height: 5.19vw;
  justify-content: space-between;
  margin: 1.81vw 0 0 2.76vw;
}

.section12 {
  z-index: 156;
  height: 5.19vw;
  background-color: rgba(247, 248, 250, 1);
  width: 43.18vw;
  justify-content: flex-start;
  align-items: flex-start;
  padding: 1.46vw 0 0 3.62vw;
}

.mod9 {
  z-index: auto;
  width: 32.96vw;
  height: 1.73vw;
}

.info13 {
  z-index: 158;
  width: 2.42vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 1.2vw;
  line-height: 1.73vw;
  text-align: left;
}

.word35 {
  z-index: 160;
  width: 2.42vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 1.2vw;
  line-height: 1.73vw;
  text-align: left;
  margin-left: 7.95vw;
}

.word36 {
  z-index: 162;
  width: 2.42vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 1.2vw;
  line-height: 1.73vw;
  text-align: left;
  margin-left: 16.76vw;
}

.section13 {
  z-index: 157;
  height: 5.19vw;
  background-color: rgba(247, 248, 250, 1);
  width: 43.27vw;
  justify-content: flex-start;
  align-items: flex-start;
  padding: 1.46vw 0 0 3.54vw;
}

.outer5 {
  z-index: auto;
  width: 33.13vw;
  height: 1.73vw;
}

.word37 {
  z-index: 159;
  width: 2.42vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 1.2vw;
  line-height: 1.73vw;
  text-align: left;
}

.word38 {
  z-index: 161;
  width: 2.42vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 1.2vw;
  line-height: 1.73vw;
  text-align: left;
  margin-left: 8.12vw;
}

.info14 {
  z-index: 163;
  width: 2.42vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 1.2vw;
  line-height: 1.73vw;
  text-align: center;
  margin-left: 16.76vw;
}

.main12 {
  z-index: auto;
  width: 77.55vw;
  height: 1.21vw;
  margin: 0.86vw 0 0 7.59vw;
}

.word39 {
  z-index: 164;
  width: 0.44vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.86vw;
  line-height: 1.21vw;
  text-align: left;
}

.info15 {
  z-index: 126;
  width: 5.19vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.86vw;
  line-height: 1.21vw;
  text-align: left;
  margin-left: 7.35vw;
}

.info16 {
  z-index: 136;
  width: 1.47vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.86vw;
  line-height: 1.21vw;
  text-align: left;
  margin-left: 15.81vw;
}

.word40 {
  z-index: 165;
  width: 0.44vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.86vw;
  line-height: 1.21vw;
  text-align: left;
  margin-left: 17.1vw;
}

.word41 {
  z-index: 127;
  width: 5.19vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.86vw;
  line-height: 1.21vw;
  text-align: left;
  margin-left: 7.35vw;
}

.txt13 {
  z-index: 137;
  width: 1.47vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.86vw;
  line-height: 1.21vw;
  text-align: left;
  margin-left: 15.81vw;
}

.main13 {
  z-index: auto;
  width: 90.76vw;
  height: 0.09vw;
  justify-content: space-between;
  margin: 1.2vw 0 0 2.84vw;
}

.main14 {
  z-index: auto;
  width: 77.64vw;
  height: 1.21vw;
  margin: 1.03vw 0 0 7.51vw;
}

.info17 {
  z-index: 166;
  width: 0.52vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.86vw;
  line-height: 1.21vw;
  text-align: left;
}

.info18 {
  z-index: 128;
  width: 5.19vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.86vw;
  line-height: 1.21vw;
  text-align: left;
  margin-left: 7.35vw;
}

.word42 {
  z-index: 138;
  width: 1.47vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.86vw;
  line-height: 1.21vw;
  text-align: left;
  margin-left: 15.81vw;
}

.info19 {
  z-index: 167;
  width: 0.52vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.86vw;
  line-height: 1.21vw;
  text-align: left;
  margin-left: 16.93vw;
}

.word43 {
  z-index: 129;
  width: 5.19vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.86vw;
  line-height: 1.21vw;
  text-align: left;
  margin-left: 7.43vw;
}

.word44 {
  z-index: 139;
  width: 1.47vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.86vw;
  line-height: 1.21vw;
  text-align: left;
  margin-left: 15.81vw;
}

.main15 {
  z-index: auto;
  width: 90.76vw;
  height: 0.09vw;
  justify-content: space-between;
  margin: 1.2vw 0 0 2.84vw;
}

.main16 {
  z-index: auto;
  width: 77.21vw;
  height: 1.21vw;
  margin: 1.03vw 0 0 7.51vw;
}

.word45 {
  z-index: 168;
  width: 0.52vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.86vw;
  line-height: 1.21vw;
  text-align: left;
}

.word46 {
  z-index: 130;
  width: 5.19vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.86vw;
  line-height: 1.21vw;
  text-align: left;
  margin-left: 7.35vw;
}

.word47 {
  z-index: 140;
  width: 1.04vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.86vw;
  line-height: 1.21vw;
  text-align: left;
  margin-left: 15.81vw;
}

.word48 {
  z-index: 169;
  width: 0.52vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.86vw;
  line-height: 1.21vw;
  text-align: left;
  margin-left: 17.36vw;
}

.info20 {
  z-index: 131;
  width: 5.19vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.86vw;
  line-height: 1.21vw;
  text-align: left;
  margin-left: 7.43vw;
}

.word49 {
  z-index: 141;
  width: 1.04vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.86vw;
  line-height: 1.21vw;
  text-align: left;
  margin-left: 15.81vw;
}

.main17 {
  z-index: auto;
  width: 90.76vw;
  height: 0.09vw;
  justify-content: space-between;
  margin: 1.2vw 0 0 2.84vw;
}


.main20 {
  z-index: auto;
  width: 77.21vw;
  height: 1.21vw;
  margin: 0.94vw 0 0 7.51vw;
}

.info21 {
  z-index: 170;
  width: 0.52vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.86vw;
  line-height: 1.21vw;
  text-align: left;
}

.word50 {
  z-index: 132;
  width: 5.19vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.86vw;
  line-height: 1.21vw;
  text-align: left;
  margin-left: 7.35vw;
}

.txt14 {
  z-index: 142;
  width: 1.04vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.86vw;
  line-height: 1.21vw;
  text-align: left;
  margin-left: 15.81vw;
}

.txt15 {
  z-index: 171;
  width: 0.52vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.86vw;
  line-height: 1.21vw;
  text-align: left;
  margin-left: 17.36vw;
}

.word51 {
  z-index: 133;
  width: 5.19vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.86vw;
  line-height: 1.21vw;
  text-align: left;
  margin-left: 7.43vw;
}

.txt16 {
  z-index: 143;
  width: 1.04vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.86vw;
  line-height: 1.21vw;
  text-align: left;
  margin-left: 15.81vw;
}

.main21 {
  z-index: auto;
  width: 90.76vw;
  height: 0.09vw;
  justify-content: space-between;
  margin: 1.29vw 0 0 2.84vw;
}

.main22 {
  z-index: auto;
  width: 77.21vw;
  height: 1.21vw;
  margin: 0.94vw 0 0 7.51vw;
}

.txt17 {
  z-index: 172;
  width: 0.52vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.86vw;
  line-height: 1.21vw;
  text-align: left;
}

.info22 {
  z-index: 134;
  width: 5.19vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.86vw;
  line-height: 1.21vw;
  text-align: left;
  margin-left: 7.35vw;
}

.word52 {
  z-index: 144;
  width: 1.04vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.86vw;
  line-height: 1.21vw;
  text-align: left;
  margin-left: 15.81vw;
}

.word53 {
  z-index: 173;
  width: 0.52vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.86vw;
  line-height: 1.21vw;
  text-align: left;
  margin-left: 17.36vw;
}

.info23 {
  z-index: 135;
  width: 5.19vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.86vw;
  line-height: 1.21vw;
  text-align: left;
  margin-left: 7.43vw;
}

.info24 {
  z-index: 145;
  width: 1.04vw;
  display: block;
  overflow-wrap: break-word;
  color: rgba(51, 51, 51, 1);
  font-size: 0.86vw;
  line-height: 1.21vw;
  text-align: left;
  margin-left: 15.81vw;
}

.main23 {
  z-index: auto;
  width: 90.76vw;
  height: 0.09vw;
  justify-content: space-between;
  margin: 1.64vw 0 0 2.84vw;
}

.bd-bottom {
      border-bottom: 1px solid #f5f5f5;
    }
.bd-right {
  border-right: 1px solid #f5f5f5;
}
.flex-bd {
    border: 1px solid #f5f5f5;
}
.offer-bd-right {
    border-right: 0;
}
.offer-bd-left {
    border-left: 0;
}
.offer-bd-bot {
    border-bottom: 0;
}
.offer-bd-top {
    border-top: 0;
}

.offer-padding-r {
    padding: 0 ;
}
@media (min-width: 576px) {
    .offer-padding-r {
      padding-right: 15px;
      padding-left: 15px;
    }
}

@media (min-width: 768px) {
    .offer-padding-r {
      padding-right: 15px;
      padding-left: 15px;
    }
}
@media (min-width: 992px){
    .offer-padding-r {
        padding-right: 0;
        padding-left: 15px;
    }
}
@media (min-width: 1024px) {
    .offer-padding-r {
        padding-right: 0px;
    }
}


.offer-padding-l {
    padding-left: 0;
}
@media (min-width: 576px) {
    .offer-padding-f {
         padding-right: 15px;
        padding-left: 15px;
    }
}

@media (min-width: 768px) {
    .offer-padding-f {
      padding-right: 15px;
        padding-left: 15px;
    }
}
@media (min-width: 992px){
    .offer-padding-f {
        padding-left: 0;
        padding-right: 15px;
    }
}


.flex {
  display: flex;
  flex-wrap: nowrap;
  justify-content: center;
  align-items: center;
}

.flex .flex-item {
    position: relative;
    min-height: 1px;
    padding-left: 15px;
    padding-right: 15px;
    flex-grow: 1;
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    align-items: center;
}
.flex .flex-grow-five {
    flex-grow: 5;
}
.flex.flex-wrap {
  flex-wrap: wrap;
} 

.flex .flex-item .item-icon {
  fill: currentColor;
  overflow: hidden;
  padding: 0 10px;
}
.flex .flex-item .item-icon img {

}
.flex .flex-item .item-icon .icon {
    width: 35px;
    height: 35px;
    color: #32438f !important;
}
.flex .flex-item .item-content h4{
    margin: 0;
    font-size: 15px;
    padding: 5px 0;
}
.flex .flex-item .item-content a {
    display: block;
    text-align: center;
    font-size: 20px;
    font-weight: bold;
}
#statistics_store_num {
    color: #418CD4
}
#statistics_product_num {
    color: #5FBEB6
}
#statistics_order_num {
    color: #FFB77E;
}
#statistics_trade_sum {
    color: #A9BBDB;
}
#statistics_settle_sum {
    color: #9F8871;
}
.basic {
    background: #ffffff;
}
.basic .basis-head {
    
}
.basic .basis-head h3 {
    margin: 0;
    padding-top: 15px;
    padding-bottom: 15px;
    padding-left: 30px;
    font-size: 16px;
    font-weight: 600;
}
.basic .basis-content {
  padding: 0;
  margin-bottom: 2px;
}
.basic .basis-content li {
    background: #fff;
    padding: 42px 0;
}
.basic .basis-content li:hover {
     background: #f5f5f5;
     cursor: pointer;
   }
.basic .basis-content .item-content {

}
.basic .basis-content .item-content a {
    text-align: left;
    font-size: 24px;
    color: #5264B3;
    margin-left: 5px;
}
.basic .basis-nav {
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.basic .basis-nav .basis-nav-tab{
  margin-left: 30px;
}
.basic .basis-nav .basis-nav-tab-sub {
  margin-right: 30px;
}
.basic .basis-nav .basis-nav-tab,
.basic .basis-nav .basis-nav-tab-sub {
    display: flex;

}
.basic .basis-nav .basis-nav-tab li,
.basic .basis-nav .basis-nav-tab-sub li {
    padding-top: 11px;
    padding-bottom: 11px;
    padding-left: 5px;
    padding-right: 5px;
    height: 47px;
}
.basic .basis-nav .basis-nav-tab li {
  margin-right: 30px;
}
.basic .basis-nav .basis-nav-tab-sub li {
  margin-left: 30px;
}
.basic .basis-nav .basis-nav-tab li a {
   font-size: 16px;
  display: block;
  height: 100%;
  font-weight: 600; 
}
.basic .basis-nav .basis-nav-tab-sub li a{
  font-size: 14px;
  color: #7b7b7b;
}
.basic .basis-nav .basis-nav-tab .current,
.basic .basis-nav .basis-nav-tab-sub .current {
  
    border-bottom: 3px solid #5264B3;
}
.basic .basis-nav .basis-nav-tab .current a,
.basic .basis-nav .basis-nav-tab-sub .current a {
  color: #5264B3;
}

.basic .basis-group {
      text-align: center;
    margin: 0 40px;
    margin-top: 1px;
    padding-top: 20px;
}
.basic .basis-group .basis-group-inner {
    height: 38px;
    line-height: 38px;
}
.basic .basis-group dt {
   background: #EFF2F9;
   height: 38px;
     line-height: 38px;
 }
.basic .basis-group dd{
   height: 38px;
   line-height: 38px;
   color: #5264B3;
 }
.basic .basis-group dd:nth-child(odd) {
   background:#F7F7F7;
 }
.basic .basis-group {
   background: #fff;
   min-height: 288px;
 }
.basic .basis-group span {
   padding: 0 5px;
   height: 38px;
   overflow:hidden;
 }

  .page-container .main-content {
      padding-top: 15px;
      padding-left: 15px;
  }
  /* 新增店铺，商品，头条，交易 */
  .increase_items {
    background: #fff; 
    padding: 40px 0;
    border-radius: 5px;
  }
.basis-body .icon {
   color: #32438f !important;
}
    </style>
  </head>
  <body>
    <!--  <?php if($data['store_pay']==1&&$data['pay_state']==0){?>
      <div style="height: 80px;line-height: 80px;background-color: #ffebec; padding-left: 30px;"><span>请及时缴纳店铺保证金及服务费，否则平台可能会关闭您的店铺！</span><a id="to_pay" class="btn btn-default btn-primary btn-defined" href="javascript:;">立即缴费</a></div>
     <?php } ?> -->
    <div class="page flex-col">
      <div class="section1 flex-col">
        <div class="mod1 flex-col">
          <div class="layer1 flex-row">
            <div class="section2 flex-col">
              <div class="main1 flex-col">
                <div class="main2 flex-row">
                  <div class="mod2 flex-col"></div>
                  <span class="info1">今日订单数</span>
                </div>
                <div class="main3 flex-row">
                  <span class="word1"><?= $data['order']['day_num']?></span>
                  <span class="word2">较昨日</span>
                 <?php if($data['order']['bai_num']>=0){?>
                  <img
                    class="icon1"
                    referrerpolicy="no-referrer"
                    src="https://lanhu.oss-cn-beijing.aliyuncs.com/SketchPng726579a345496b45a12f366e897012e3b19c92fc6334c872e6fbdd3926e09f1e"
                  />
                 <?php }else{ ?>
                    <img
                    class="icon1"
                    referrerpolicy="no-referrer"
                    src="https://lanhu.oss-cn-beijing.aliyuncs.com/SketchPng4842d256a4068ff72d69fead7101a8dd4fb4ab38c32c89dcce21373e7b2c670f"
                  />
                 <?php }?>
                  <span class="info2"><?= $data['order']['bai_num']>0?intval($data['order']['bai_num']):intval($data['order']['bai_num']*-1)?>%</span>
                </div>
                <div class="main4 flex-col"></div>
              </div>
            </div>
            <div class="section3 flex-col">
              <div class="layer2 flex-col">
                <div class="bd1 flex-row">
                  <div class="section4 flex-col"></div>
                  <span class="word3">今日订单收入(元)</span>
                </div>
                <div class="bd2 flex-row">
                  <span class="word4"><?= $data['order']['day_pay_amount']?></span>
                  <span class="info3">较昨日</span>
                  <?php if($data['order']['bai_pay_amount']>=0){?>
                  <img
                    class="icon2"
                    referrerpolicy="no-referrer"
                    src="https://lanhu.oss-cn-beijing.aliyuncs.com/SketchPng726579a345496b45a12f366e897012e3b19c92fc6334c872e6fbdd3926e09f1e"
                  />
                 <?php }else{ ?>
                    <img
                    class="icon2"
                    referrerpolicy="no-referrer"
                    src="https://lanhu.oss-cn-beijing.aliyuncs.com/SketchPng4842d256a4068ff72d69fead7101a8dd4fb4ab38c32c89dcce21373e7b2c670f"
                  />
                 <?php }?>
                  <span class="txt1"><?= $data['order']['bai_pay_amount']>0?intval($data['order']['bai_num']):intval($data['order']['bai_pay_amount']*-1)?>%</span>
                </div>
                <div class="bd3 flex-col"></div>
              </div>
            </div>
            <div class="section5 flex-col">
              <div class="bd4 flex-col">
                <div class="box1 flex-row">
                  <div class="mod3 flex-col"></div>
                  <span class="txt2">今日退款单数</span>
                </div>
                <div class="box2 flex-row">
                  <span class="info4"><?= $data['order']['day_return_num']?></span>
                  <span class="word5">较昨日</span>
                  <?php if($data['order']['bai_return_num']>=0){?>
                  <img
                    class="icon3"
                    referrerpolicy="no-referrer"
                    src="https://lanhu.oss-cn-beijing.aliyuncs.com/SketchPng726579a345496b45a12f366e897012e3b19c92fc6334c872e6fbdd3926e09f1e"
                  />
                 <?php }else{ ?>
                    <img
                    class="icon3"
                    referrerpolicy="no-referrer"
                    src="https://lanhu.oss-cn-beijing.aliyuncs.com/SketchPng4842d256a4068ff72d69fead7101a8dd4fb4ab38c32c89dcce21373e7b2c670f"
                  />
                 <?php }?>
                  <span class="word6"><?= $data['order']['bai_return_num']>0?intval($data['order']['bai_num']):intval($data['order']['bai_return_num']*-1)?>%</span>
                </div>
                <div class="box3 flex-col"></div>
              </div>
            </div>
            <div class="section6 flex-col">
              <div class="layer3 flex-col">
                <div class="bd5 flex-row">
                  <div class="bd6 flex-col"></div>
                  <span class="info5">今日退款订单总额(元)</span>
                </div>
                <div class="bd7 flex-row">
                  <span class="word7"> <?= $data['order']['day_return_money']?></span>
                  <span class="word8">较昨日</span>
                  <?php if($data['order']['bai_return_money']>=0){?>
                  <img
                    class="icon4"
                    referrerpolicy="no-referrer"
                    src="https://lanhu.oss-cn-beijing.aliyuncs.com/SketchPng726579a345496b45a12f366e897012e3b19c92fc6334c872e6fbdd3926e09f1e"
                  />
                 <?php }else{ ?>
                    <img
                    class="icon4"
                    referrerpolicy="no-referrer"
                    src="https://lanhu.oss-cn-beijing.aliyuncs.com/SketchPng4842d256a4068ff72d69fead7101a8dd4fb4ab38c32c89dcce21373e7b2c670f"
                  />
                 <?php }?>
                  <span class="txt3"><?= $data['order']['bai_return_money']>0?intval($data['order']['bai_num']):intval($data['order']['bai_return_money']*-1)?>%</span>
                </div>
                <div class="bd8 flex-col"></div>
              </div>
            </div>
          </div>
          <div class="layer4 flex-row">
            <div class="box4 flex-col">
              <div class="layer5 flex-row">
                <img
                  class="img1"
                  referrerpolicy="no-referrer"
                  src="https://lanhu.oss-cn-beijing.aliyuncs.com/SketchPng313ef87581b210f64ba333c0d5c85e97e9460b263862f0fd93fb5b3cb8fb4193"
                />
                <div class="outer1 flex-col">
                  <span class="word9">交易总额(元)</span>
                  <span class="word10"><?=$data['all']['all_money']?></span>
                </div>
              </div>
            </div>
            <div class="box5 flex-col">
              <div class="bd9 flex-row">
                <img
                  class="img2"
                  referrerpolicy="no-referrer"
                  src="https://lanhu.oss-cn-beijing.aliyuncs.com/SketchPnge4cf744a77899277663b6f69d8219bc35388f94d73f229c8a22f63a9cfb5f0a3"
                />
                <div class="layer6 flex-col">
                  <span class="info6">退款总额(元)</span>
                  <span class="word11"><?=$data['all']['return_all_money']?></span>
                </div>
              </div>
            </div>
            <div class="box6 flex-col">
              <div class="main5 flex-row">
                <img
                  class="img3"
                  referrerpolicy="no-referrer"
                  src="https://lanhu.oss-cn-beijing.aliyuncs.com/SketchPngd9f8672d025ade1f70ee74f5084d2d410b4c258641930f6f9ed1d22b9b08be92"
                />
                <div class="layer7 flex-col">
                  <span class="txt4">提现总额(元)</span>
                  <span class="word12"><?=$data['all']['withdarw_all_money']?></span>
                </div>
              </div>
            </div>
          </div>
          <div class="layer8 flex-row">
            <div class="group1 flex-col" id="daifa">
              <div class="bd10 flex-row">
                <span class="word13">待发货订单</span>
                <img
                  class="icon5"
                  referrerpolicy="no-referrer"
                  src="https://lanhu.oss-cn-beijing.aliyuncs.com/SketchPng57c5e589c49e870b318592de18f38ec9f8e2827c35da04edc2c3cd1ac5138fc1"
                />
              </div>
              <div class="bd11 flex-row"><span class="word14"><?=$data['order']['wait_shipping_num']?> </span></div>
            </div>
            <div class="group2 flex-col" id="return-refund">
              <div class="layer9 flex-row">
                <span class="txt5">退款退货处理</span>
                <img
                  class="label1"
                  referrerpolicy="no-referrer"
                  src="https://lanhu.oss-cn-beijing.aliyuncs.com/SketchPng57c5e589c49e870b318592de18f38ec9f8e2827c35da04edc2c3cd1ac5138fc1"
                />
              </div>
              <div class="layer10 flex-row"><span class="info7"><?=$data['return']['review_num']?> </span></div>
            </div>
            <div class="group3 flex-col" id="pay-loding">
              <div class="group4 flex-row">
                <span class="word15">出售中</span>
                <img
                  class="label2"
                  referrerpolicy="no-referrer"
                  src="https://lanhu.oss-cn-beijing.aliyuncs.com/SketchPng57c5e589c49e870b318592de18f38ec9f8e2827c35da04edc2c3cd1ac5138fc1"
                />
              </div>
              <div class="group5 flex-row"><span class="txt6"><?=$data['product']['verify_passed_off_num']?></span></div>
            </div>
            <div class="group6 flex-col" id="daique">
              <div class="layer11 flex-row">
                <span class="word16">待确认账单</span>
                <img
                  class="label3"
                  referrerpolicy="no-referrer"
                  src="https://lanhu.oss-cn-beijing.aliyuncs.com/SketchPng57c5e589c49e870b318592de18f38ec9f8e2827c35da04edc2c3cd1ac5138fc1"
                />
              </div>
              <div class="layer12 flex-row"><span class="txt7"><?=$data['order']['wait_pay_num']?></span></div>
            </div>
          </div>
          <div class="layer13 flex-row">
            <div class="mod4 flex-col">
              <div class="box7 flex-row">
                <div class="group7 flex-col">
                  <img
                    class="label4"
                    referrerpolicy="no-referrer"
                    src="https://lanhu.oss-cn-beijing.aliyuncs.com/SketchPng41974723764b2d01079d03afcd1b34905476dde7acc7d3ebcabf35164a0c0ab3"
                  />
                  <span class="txt8">总订单数</span>
                  <span class="txt9"><?=$data['zong']['order_num']?></span>
                </div>
                <div class="group8 flex-col"></div>
                <div class="group9 flex-col">
                  <img
                    class="icon6"
                    referrerpolicy="no-referrer"
                    src="https://lanhu.oss-cn-beijing.aliyuncs.com/SketchPng69a25f5791dccf1416349851f073370b8e61d50d4b8a15244f6dc3e1818e3c1b"
                  />
                  <span class="word17">本月订单数</span>
                  <span class="word18"><?=$data['zong']['new_order_num']?></span>
                </div>
              </div>
            </div>
            <div class="mod5 flex-col">
              <div class="wrap1 flex-row">
                <div class="layer14 flex-col">
                  <img
                    class="label5"
                    referrerpolicy="no-referrer"
                    src="https://lanhu.oss-cn-beijing.aliyuncs.com/SketchPng9b643a710f3849a1acac88348da337aa090cc57b7fced1e6e322eeace2f35760"
                  />
                  <span class="word19">总退款订单</span>
                  <span class="info8"><?=$data['zong']['return_num']?></span>
                </div>
                <div class="layer15 flex-col"></div>
                <div class="layer16 flex-col">
                  <img
                    class="icon7"
                    referrerpolicy="no-referrer"
                    src="https://lanhu.oss-cn-beijing.aliyuncs.com/SketchPngf61986834428c58e8d677cb5df8bdbd72c1121b94104ec671cd23e2d5977eba3"
                  />
                  <span class="word20">本月退款订单</span>
                  <span class="word21"><?=$data['zong']['new_return_num']?></span>
                </div>
              </div>
            </div>
            <div class="mod6 flex-col">
              <div class="outer2 flex-row">
                <div class="layer17 flex-col">
                  <img
                    class="icon8"
                    referrerpolicy="no-referrer"
                    src="https://lanhu.oss-cn-beijing.aliyuncs.com/SketchPng5f34bf6f1b636b77b11b92e8a89e52f7df2115354c7146a98882f51d0e50711f"
                  />
                  <span class="word22">总提现金额</span>
                  <span class="word23"><?=$data['zong']['withdraw_amount']?></span>
                </div>
                <div class="layer18 flex-col"></div>
                <div class="layer19 flex-col">
                  <img
                    class="label6"
                    referrerpolicy="no-referrer"
                    src="https://lanhu.oss-cn-beijing.aliyuncs.com/SketchPng8422a89b82675f1da213b0bcfa66b1d34be3467e1438f6338c317172cf0892aa"
                  />
                  <span class="info9">本月提现金额</span>
                  <span class="word24"><?=$data['zong']['new_withdraw_amount']?></span>
                </div>
              </div>
            </div>
          </div>
          <div class="layer20 flex-col" id="orders">
            <div class="main6 flex-col">
              <div class="section7 flex-row">
                <span class="word25 kind current" data-for='kind' data-kind="order"><a href="javascript:;">订单统计</a></span>
                <span class="word26 kind" data-for='kind' data-kind="buy"><a href="javascript:;">销售统计</a></span>
                <span class="info10 orderTimeLine" data-for="date"  data-days="1"><a href="javascript:;">今日</a></span>
                <span class="info11 orderTimeLine current" data-for="date" data-days="7"><a href="javascript:;">本周</a></span>
                <span class="word27 orderTimeLine" data-for="date" data-days="30"><a href="javascript:;">本月</a></span>
               <!--  <div class="box8 flex-col">
                  <div class="outer3 flex-row">
                    <span class="word28">2021-09-09~2021-09-10</span>
                    <img
                      class="icon9"
                      referrerpolicy="no-referrer"
                      src="https://lanhu.oss-cn-beijing.aliyuncs.com/SketchPngd2c9d8f3b2d4ff47d27bf189bcc81047da1b529922f88ca496a7c93ab927f21c"
                    />
                  </div>
                </div> -->
              </div>
              <div id="order-time-line" style="height: 450px; width: 100%;"></div>
            </div>
          </div>
          <div class="layer22 flex-col">
           <div class="col-sm-12 col-md-6 offer-padding-f">
                    <div class="basic" id="goods">
                        <div class="basis-head">
                            <div class="basis-nav">
                                <div class="basis-nav-tab">
                               
                                    <li data-for="kind" data-kind="product" class = "border"><a href="javascript:;" ><?=__('商品排名')?></a></li>
                                </div>
                                <div class="basis-nav-tab-sub">
                                    <li  class = "product current" data-for="date" data-date="today"><a href="javascript:;" ><?=__('今日')?></a></li>
                                    <li  class = "product" data-for="date" data-date="week"><a href="javascript:;" ><?=__('本周')?></a></li>
                                    <li  class = "product" data-for="date" data-date="month"><a href="javascript:;" ><?=__('本月')?></a></li>
                                </div>
                            </div>


                        </div>
                        <div class="basis-body">
                            <div class="basis-body-content">
                              <dl class = "basis-group" id="product_group">
                               <dt class = "row basis-group-inner"> 
                                      <span class = "col-xs-3"><?=__('排名')?></span>
                                      <span class = "col-xs-3"><?=__('商品')?></span>
                                      <span class = "col-xs-3"><?=__('销量')?></span>
                               </dt>

                               <?php foreach ($data['sales']['store'] as $key => $row ) :?> 
                                  <dd class = "row"> 
                                      <span class = "col-xs-3"><?=$key+1?></span>
                                      <span class = "col-xs-3"><?=$row['item_name']?></span>
                                      <span class = "col-xs-3"><?=$row['order_item_nums']?></span>
                                  </dd>
                               <?php endforeach; ?>
                              </dl>
                            </div>
                            
                        </div>
                    </div>
           </div>

            <div class="col-sm-12 col-md-6 offer-padding-f">
                    <div class="basic" id="sales">
                        <div class="basis-head">
                            <div class="basis-nav">
                                <div class="basis-nav-tab">
                               
                                    <li data-for="kind" data-kind="category" class = "border"><a href="javascript:;" ><?=__('分类排名')?></a></li>
                                </div>
                                <div class="basis-nav-tab-sub">
                                    <li class = "category current" data-for="date" data-date="today"><a href="javascript:;" ><?=__('今日')?></a></li>
                                    <li class = "category" data-for="date" data-date="week"><a href="javascript:;" ><?=__('本周')?></a></li>
                                    <li class = "category" data-for="date" data-date="month"><a href="javascript:;" ><?=__('本月')?></a></li>
                                </div>
                            </div>


                        </div>
                        <div class="basis-body">
                            <div class="basis-body-content">
                              <dl class = "basis-group" id="category_group">
                               <dt class = "row basis-group-inner"> 
                                      <span class = "col-xs-3"><?=__('排名')?></span>
                                      <span class = "col-xs-3"><?=__('分类')?></span>
                                      <span class = "col-xs-3"><?=__('销量')?></span>
                               </dt>

                               <?php foreach ($data['sales']['store'] as $key => $row ) :?> 
                                  <dd class = "row"> 
                                      <span class = "col-xs-3"><?=$key+1?></span>
                                      <span class = "col-xs-3"><?=$row['category_name']?></span>
                                      <span class = "col-xs-3"><?=$row['order_item_nums']?></span>
                                  </dd>
                               <?php endforeach; ?>
                              </dl>
                            </div>
                            
                        </div>
                    </div>
           </div>
          </div>
        </div>
      </div>
    </div>
  </body>
</html>


<!-- Imported scripts on this page -->
<script src="<?=$this->js('plugins/jvectormap/jquery-jvectormap-1.2.2.min', true)?>"></script>
<script src="<?=$this->js('plugins/jvectormap/regions/jquery-jvectormap-world-mill-en', true)?>"></script>
<script src="<?=$this->js('qianyi-widgets')?>"></script>
<script src="<?=$this->js('controllers/dashboard')?>"></script>

<script type="text/javascript">
    $(function() {

        $('#show_pv').click(function(){
            var title = __('PV列表');
            var url = SYS.CONFIG.index_url + '?mdu=&ctl=Log_Action&met=pv';

            parent.tab.addTabItem({
                tabid: 'show_pv',
                text : title,
                url  : url
            });
        });

        $('#show_uv').click(function(){
            var title = __('UV列表');
            var url = SYS.CONFIG.index_url + '?mdu=&ctl=Log_Action&met=uv';

            parent.tab.addTabItem({
                tabid: 'show_uv',
                text : title,
                url  : url
            });
        });

        $('#day_num').click(function () {
            var title = __('今日订单总数');
            var  static_act= $(this).attr("static_act"); 
            
            var url = SYS.CONFIG.index_url + '?mdu=seller&ctl=Order_Base&met=index&static_act=' + static_act ;

            parent.tab.addTabItem({
                tabid: 'day_num',
                text: title,
                url: url
            });
        });
        $('#day_num1').click(function () {
            var title = __('今日付款订单总数');
            var  static_act= $(this).attr("static_act"); 
            
            var url = SYS.CONFIG.index_url + '?mdu=seller&ctl=Order_Base&met=index&static_act=' + static_act ;

            parent.tab.addTabItem({
                tabid: 'day_num1',
                text: title,
                url: url
            });
        });

        $('#day_num2').click(function () {
            var title = __('今日未付款订单总数');
            var  static_act= $(this).attr("static_act"); 
            
            var url = SYS.CONFIG.index_url + '?mdu=seller&ctl=Order_Base&met=index&static_act=' + static_act ;

            parent.tab.addTabItem({
                tabid: 'day_num2',
                text: title,
                url: url
            });
        });



        $('#total_num').click(function () {
            var title = __('总订单数');
            var  static_act= $(this).attr("static_act"); 
            var url = SYS.CONFIG.index_url + '?mdu=seller&ctl=Order_Base&met=index&static_act=' + static_act ;

            parent.tab.addTabItem({
                tabid: 'total_num',
                text: title,
                url: url
            });
        });
    $('#fin_num').click(function () {
        var title = __('已完成');
        var  static_act= $(this).attr("static_act"); 
        var url = SYS.CONFIG.index_url + '?mdu=seller&ctl=Order_Base&met=index&static_act=' + static_act ;

        parent.tab.addTabItem({
            tabid: 'fin_num',
            text: title,
            url: url
        });
    });
    $('#ship_num').click(function () {
        var title = __('已发货');
        var  static_act= $(this).attr("static_act"); 
        var url = SYS.CONFIG.index_url + '?mdu=seller&ctl=Order_Base&met=index&static_act=' + static_act ;

        parent.tab.addTabItem({
            tabid: 'ship_num',
            text: title,
            url: url
        });
    });
    $('#wait_pay_num').click(function () {
        var title = __('等待付款');
        var  static_act= $(this).attr("static_act"); 
        var url = SYS.CONFIG.index_url + '?mdu=seller&ctl=Order_Base&met=index&static_act=' + static_act ;

        parent.tab.addTabItem({
            tabid: 'wait_pay_num',
            text: title,
            url: url
        });
    });
    $('#eva_num').click(function () {
        var title = __('待评价');
        var  static_act= $(this).attr("static_act"); 
        var url = SYS.CONFIG.index_url + '?mdu=seller&ctl=Order_Base&met=index&static_act=' + static_act ;

        parent.tab.addTabItem({
            tabid: 'eva_num',
            text: title,
            url: url
        });
    });
        $('#store_state_id').click(function () {
        var title = __('店铺状态');
        var url = SYS.CONFIG.index_url + '?mdu=seller&ctl=Store_Base&met=index';

        parent.tab.addTabItem({
            tabid: 'store_state_id',
            text: title,
            url: url
        });
    });
    
    // 统计商品信息
    $('.product_statics').click(function () {
        var title = $(this).attr("tabtxt");
        var tabid = $(this).attr("tabid");
        var product_verify_id = $(this).attr("productverifyid");
        var product_state_id = $(this).attr("productstateid");
        
         var url = SYS.CONFIG.index_url + '?mdu=seller&ctl=Product_Base&met=index';
        if(typeof product_verify_id != 'undefined' && product_verify_id >0){
           url += "&product_verify_id=" + product_verify_id ;
        }

        if(typeof product_state_id != 'undefined' && product_state_id >0){
            url += "&product_state_id=" + product_state_id ;
        }
        

        parent.tab.addTabItem({
            tabid: 'total_num'+tabid ,
            text: title,
            url: url
        });
    });

    // 退款统计信息
    
    $('.rebtnsinfo').click(function () {
        var title = $(this).attr("tabtxt");
        var tabid = $(this).attr("tabid");
        var return_act = $(this).attr("returnact");
   
         var url = SYS.CONFIG.index_url + '?mdu=seller&ctl=Order_Return&met=index';
        if(typeof return_act != 'undefined' && return_act >0){
           url += "&return_act=" + return_act ;
        }

        parent.tab.addTabItem({
            tabid: 'reddum'+tabid ,
            text: title,
            url: url
        });
    });
    
    

     $('#to_pay').click(function(){
            var title = __('缴费管理');
            var url = SYS.CONFIG.index_url + '?mdu=seller&ctl=Store_Base&met=pay&typ=e&menu_id=20040105';

            parent.tab.addTabItem({
                tabid: 'pay',
                text : title,
                url  : url
            });
      });

     $('#daifa').click(function(){
            var title = __('在线订单');
            var url = SYS.CONFIG.index_url + '?mdu=seller&ctl=Order_Base&met=index&typ=e&menu_id=200101';

            parent.tab.addTabItem({
                tabid: 'pay',
                text : title,
                url  : url
            });
      });


     $('#return-refund').click(function(){
            var title = __('退货单');
            var url = SYS.CONFIG.index_url + '?mdu=seller&ctl=Order_Return&met=index&typ=e&menu_id=200102';

            parent.tab.addTabItem({
                tabid: 'pay',
                text : title,
                url  : url
            });
      });


     $('#pay-loding').click(function(){
            var title = __('商品列表');
            var url = SYS.CONFIG.index_url + '?mdu=seller&ctl=Product_Base&met=index&typ=e&menu_id=20020101';

            parent.tab.addTabItem({
                tabid: 'pay',
                text : title,
                url  : url
            });
      });


      $('#daique').click(function(){
            var title = __('在线订单');
            var url = SYS.CONFIG.index_url + '?mdu=seller&ctl=Order_Base&met=index&typ=e&menu_id=200101';

            parent.tab.addTabItem({
                tabid: 'pay',
                text : title,
                url  : url
            });
      });



    });
</script>

