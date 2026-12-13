<table class='table table-bordered {{ $color ?? 'text-white' }} text-nowrap'>
    <tbody>
    <tr>
        <th scope='row'>چاه</th>
        <td>{{ $hole['hole']->Name }}</td>
    </tr>
    <tr>
        <th scope='row'>کد ایستگاه</th>
        <td>{{ $hole['hole']['id'] }}</td>
    </tr>
    <tr>
        <th scope='row'>برق</th>
        <td>{{ $hole['hole']['Acstatus'] ? 'وصل' : 'قطع' }}</td>
    </tr>
    <tr>
        <th scope=='row'>وضعیت</th>
        <td>{{ $hole['hole']['status'] ? 'عادی' : 'غیر عادی' }}</td>
    </tr>
    <tr>
        <th scope=='row'>وضعیت پمپ</th>
        <td>{{ $hole['hole']['PumpStatus'] == 1 ? 'وصل' : 'قطع' }}</td>
    </tr>
    <tr>
        <th scope=='row'>آخرین ارتباط</th>
        <td>{{ str_replace('00:00:00','',str_replace('-','/',$hole['device']->getLastConnection() == 'تا به حال ارتباطی نداشته' ? $hole['device']->getLastConnection($hole['hole']->hid) : verta($hole['device']->getLastConnection($hole['hole']->hid)))) }}</td>
    </tr>
    </tbody>
</table>
