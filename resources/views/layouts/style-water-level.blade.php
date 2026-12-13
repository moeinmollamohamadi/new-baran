@push('head')
    <style>
        .pool-container {
            position: relative;
            width: 190px;
            height: 130px;
        }

        .pool1 {
            width: 200px;
            height: 140px;
            background: #e0f7fa;
            border-left: 8px solid #808780;
            border-right: 8px solid #808780;
            border-bottom: 8px solid #808780;
            border-top: none;
            border-bottom-left-radius: 15px;
            border-bottom-right-radius: 15px;
            position: relative;
            /*overflow: hidden;*/
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
        }

        .water {
            position: absolute;
            bottom: 0;
            width: 100%;

            background: linear-gradient(to top, #00aaff, #66d9ff);
            border-bottom-left-radius: 15px;
            border-bottom-right-radius: 15px;
            transition: height 0.5s ease;

        }

        .water::after {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: radial-gradient(circle, rgba(255, 255, 255, 0.15) 1px, transparent 1px);
            background-size: 10px 10px;
            opacity: 0.5;
            pointer-events: none;
        }

        .pool2 {
            width: 200px;
            height: 140px;
            background: #e0f7fa;
            border-left: 8px solid #808780;
            border-right: 8px solid #808780;
            border-bottom: 8px solid #808780;
            border-top: none;
            border-bottom-left-radius: 15px;
            border-bottom-right-radius: 15px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
            /* تغییر به یک ذوزنقه با transform */
            transform: perspective(150px) rotateX(10deg);

        }
        .circle-pool {
            width: 200px;
            height: 200px;
            background: #e0f7fa;
            border: 6px solid #0088cc;
            border-radius: 50%;
            position: relative;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
            overflow: hidden;
        }

        .circle-water {
            position: absolute;
            bottom: 0;
            width: 100%;
            height: 50%; /* مقدار آب در استخر دایره‌ای */
            background: linear-gradient(to top, #00aaff, #66d9ff);
            border-bottom-left-radius: 50%;
            border-bottom-right-radius: 50%;
            transition: height 0.5s ease;
        }

        .circle-water::after {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: radial-gradient(circle, rgba(255, 255, 255, 0.15) 1px, transparent 1px);
            background-size: 10px 10px;
            opacity: 0.5;
            pointer-events: none;
        }



    </style>
@endpush

